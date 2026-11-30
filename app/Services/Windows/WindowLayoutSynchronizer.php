<?php

namespace App\Services\Windows;

use App\Models\Apartment;
use App\Models\Floor;
use App\Models\HousType;
use App\Models\Windows\WindowFloorPlan;
use App\Models\Windows\WindowPlan;
use App\Models\Windows\WindowPlanWindow;
use App\Services\WindowOrientation\FloorGeometryBuilder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Optional W2 synchronization of manually checked windows between floors whose SVG
 * layouts have the SAME legacy layoutFingerprint (not the image SHA-1).
 *
 * No migrations. No scheduled jobs. Never invoked by automatic window recognition.
 * The old Windows tab continues to use the original WindowService::setReviewed().
 * Every cross-image transfer requires explicit human confirmation in Windows 2.0.
 */
final class WindowLayoutSynchronizer
{
    public function __construct(
        private readonly FloorGeometryBuilder $geometryBuilder,
        private readonly WindowService $windows
    ) {
    }

    /** Read-only description for the floor editor. */
    public function describe(Floor $floor): array
    {
        $house = HousType::findOrFail($floor->hous_type_id);
        try {
            $source = $this->geometryBuilder->build($house, $floor);
        } catch (\Throwable $e) {
            return ['canSync' => false, 'reason' => 'Не удалось разобрать SVG исходного этажа.', 'floors' => []];
        }
        if (!empty($source['diagnostics']) || empty($source['apartments'])) {
            return ['canSync' => false, 'reason' => 'У исходного этажа есть ошибки SVG-контуров.', 'floors' => []];
        }
        $members = [];
        $floors = Floor::query()->where('hous_type_id', $house->id)
            ->orderBy('entrance_number')->orderBy('floor_number')->orderBy('id')->get();
        foreach ($floors as $candidate) {
            try {
                $geom = (int) $candidate->id === (int) $floor->id
                    ? $source : $this->geometryBuilder->build($house, $candidate);
                if (!empty($geom['diagnostics']) || $geom['layoutFingerprint'] !== $source['layoutFingerprint']) {
                    continue;
                }
                $state = $this->windows->floorState($candidate);
                $members[] = [
                    'id' => (int) $candidate->id,
                    'entrance' => (int) $candidate->entrance_number,
                    'floor' => (int) $candidate->floor_number,
                    'planHash' => $state['plan']?->hash,
                    'status' => $state['plan']?->status,
                    'ready' => $state && !$state['stale'] && !$state['map']->error && (bool) $state['plan'],
                    'geometry' => $geom,
                ];
            } catch (\Throwable $e) {
                // A single broken floor should not take down the whole editor.
                if ((int) $candidate->id === (int) $floor->id) {
                    return ['canSync' => false, 'reason' => 'Не удалось разобрать геометрию исходного этажа.', 'floors' => []];
                }
            }
        }
        $others = array_values(array_filter($members, fn (array $m): bool => $m['id'] !== (int) $floor->id));
        $hashes = array_values(array_unique(array_filter(array_column($members, 'planHash'))));
        $counts = $hashes ? WindowPlanWindow::query()->whereIn('plan_hash', $hashes)
            ->select('plan_hash', DB::raw('COUNT(*) as num_windows'))->groupBy('plan_hash')
            ->pluck('num_windows', 'plan_hash') : collect();
        // Show an explicit, read-only preflight of each destination. Similar geometry is
        // NOT proof of identical windows: the old automatic-search results can differ.
        $assessments = $this->assessTargets($source, $members, $floor);
        $public = array_map(static fn (array $m): array => [
            'id' => $m['id'], 'entrance' => $m['entrance'], 'floor' => $m['floor'],
            'status' => $m['status'], 'ready' => (bool) $m['ready'],
            'windows' => (int) ($counts[$m['planHash']] ?? 0),
            'assessment' => $assessments[$m['id']]['assessment'] ?? 'blocked',
            'reason' => $assessments[$m['id']]['reason'] ?? 'Не удалось проверить совместимость.',
        ], $others);
        return [
            'canSync' => count($others) > 0,
            'reason' => count($others) ? null : 'Для этого этажа не найдены совпадающие SVG-планировки.',
            'floors' => $public,
            // Only used internally when synchronizing, not exposed as JSON to the page.
            '_members' => $members,
        ];
    }

    /**
     * Group-first view: each SVG layout is a template, even when JPEG hashes differ.
     * Never writes anything. The old W-21 per-image editor remains untouched.
     */
    public function templateOverview(HousType $house): array
    {
        $groups = [];
        $floors = Floor::query()->where('hous_type_id', $house->id)
            ->orderBy('entrance_number')->orderBy('floor_number')->orderBy('id')->get();
        foreach ($floors as $floor) {
            try {
                $geometry = $this->geometryBuilder->build($house, $floor);
                if (!empty($geometry['diagnostics'])) {
                    $key = 'invalid:' . $floor->id;
                } else {
                    $key = (string) $geometry['layoutFingerprint'];
                }
            } catch (\Throwable $e) {
                $key = 'invalid:' . $floor->id;
            }
            try {
                $state = $this->windows->floorState($floor);
            } catch (\Throwable $e) {
                $state = null;
            }
            $plan = $state['plan'] ?? null;
            $groups[$key][] = [
                'id' => (int) $floor->id,
                'entrance' => (int) $floor->entrance_number,
                'floor' => (int) $floor->floor_number,
                'title' => (string) ($floor->title ?: $floor->slug),
                'status' => (!empty($state['stale']) || !empty($state['map']->error)) ? 'stale' : ($plan?->status ?? 'none'),
                'planHash' => $plan?->hash,
            ];
        }
        $output = [];
        foreach ($groups as $fingerprint => $members) {
            $isInvalid = str_starts_with($fingerprint, 'invalid:');
            $allChecked = !$isInvalid && collect($members)->every(static fn (array $m) => $m['status'] === WindowPlan::REVIEWED);
            $output[] = [
                'fingerprint' => $isInvalid ? null : $fingerprint,
                'count' => count($members),
                'representativeFloorId' => $members[0]['id'],
                'confirmed' => $allChecked,
                'ready' => !$isInvalid && collect($members)->every(static fn (array $m) => $m['planHash'] !== null && $m['status'] !== 'stale'),
                'floors' => $members,
            ];
        }
        return $output;
    }

    /**
     * Confirm ONE reviewed template and distribute its exact window markings to ALL
     * matching SVG floors. Manual/auto distinctions on targets are replaced because
     * the user explicitly chose this single canonical template for the group.
     * Private full snapshot of affected WindowPlan and WindowPlanWindow rows is saved
     * BEFORE writes. All database writes run in one transaction.
     */
    public function approveTemplate(Floor $floor, ?int $reviewer, string $expectedFingerprint, string $expectedPlanHash): array
    {
        return DB::transaction(function () use ($floor, $reviewer, $expectedFingerprint, $expectedPlanHash): array {
            $group = $this->describe($floor);
            if (empty($group['canSync'])) {
                $this->fail('Не удалось найти повторяющиеся планы. ' . ($group['reason'] ?? ''));
            }
            $members = $group['_members'];
            $source = null;
            foreach ($members as $member) {
                if ($member['id'] === (int) $floor->id) { $source = $member; break; }
            }
            if (!$source || !$source['ready'] || !$source['planHash']) {
                $this->fail('Исходный план не рассчитан или устарел.');
            }
            if (!hash_equals($expectedFingerprint, (string) $source['geometry']['layoutFingerprint']) ||
                !hash_equals($expectedPlanHash, (string) $source['planHash'])) {
                $this->fail('Планировка или исходный план изменились. Обновите страницу перед подтверждением.');
            }
            foreach ($members as $member) {
                if (!$member['ready'] || !$member['planHash']) {
                    $this->fail('Этаж ' . $member['entrance'] . '/' . $member['floor'] . ' не рассчитан или устарел.');
                }
            }
            $byHash = [];
            foreach ($members as $member) { $byHash[$member['planHash']][] = $member; }
            $hashes = array_keys($byHash);
            sort($hashes, SORT_STRING);
            $plans = WindowPlan::query()->whereIn('hash', $hashes)
                ->orderBy('hash')->lockForUpdate()->get()->keyBy('hash');
            if ($plans->count() !== count($hashes)) $this->fail('План не найден.');

            // Re-check mapping and image freshness under the same transaction.
            foreach ($members as $member) {
                $actual = $this->windows->floorState(Floor::findOrFail($member['id']));
                if (!$actual || !empty($actual['stale']) || !empty($actual['map']->error) ||
                    $actual['plan']?->hash !== $member['planHash']) {
                    $this->fail('Данные этажа изменились. Обновите страницу.');
                }
            }
            $houseFloorIds = array_column($members, 'id');
            if (WindowFloorPlan::query()->whereIn('plan_hash', $hashes)
                ->whereNotIn('floor_id', $houseFloorIds)->exists()) {
                $this->fail('Один из файлов плана используется вне этой группы. Чтобы не затронуть чужие этажи, операция отменена.');
            }
            $sourceMap = $this->contourMap($source['geometry']);
            $sourceRings = $this->w21Rings($source['geometry']);
            $sourcePlan = $plans[$source['planHash']];
            $sourceContours = $sourcePlan->contours ?? [];
            foreach ($sourceMap as $hash) {
                if (!in_array($hash, $sourceContours, true)) {
                    $this->fail('Не все квартиры исходного шаблона обработаны поиском окон.');
                }
            }
            $sourceRows = WindowPlanWindow::query()->where('plan_hash', $source['planHash'])
                ->whereIn('contour_hash', array_values($sourceMap))->orderBy('id')->get()->groupBy('contour_hash');
            if ($sourceRows->flatten(1)->isEmpty()) $this->fail('У исходного шаблона нет окон. Проверьте распознавание перед подтверждением.');

            $mapByHash = [];
            foreach ($byHash as $hash => $variants) {
                $targetPlan = $plans[$hash];
                // Cross-file W-21 pixel geometry must coincide. A matching fingerprint
                // alone is not enough if a JPEG was shifted or rescaled.
                if ($targetPlan->scale <= 0 || $sourcePlan->scale <= 0 ||
                    abs((float) $targetPlan->scale / (float) $sourcePlan->scale - 1) > 0.03 ||
                    (int) $targetPlan->width !== (int) $sourcePlan->width ||
                    (int) $targetPlan->height !== (int) $sourcePlan->height) {
                    $this->fail('Изображения одной планировки имеют разный масштаб. Перенос остановлен, чтобы не сдвинуть окна.');
                }
                foreach ($variants as $member) {
                    $map = $this->contourMap($member['geometry']);
                    if (array_keys($map) !== array_keys($sourceMap) ||
                        $this->w21Rings($member['geometry']) !== $sourceRings ||
                        (isset($mapByHash[$hash]) && $mapByHash[$hash] !== $map)) {
                        $this->fail('Неоднозначная геометрия на этаже ' . $member['entrance'] . '/' . $member['floor'] . '. Перенос отменён.');
                    }
                    $mapByHash[$hash] = $map;
                }
                foreach ($mapByHash[$hash] as $contour) {
                    if (!in_array($contour, $targetPlan->contours ?? [], true)) {
                        $this->fail('Не все квартиры одного из этажей обработаны поиском окон.');
                    }
                }
            }
            // Full private snapshot is required before modifying existing markings.
            $before = [
                'house_id' => (int) $floor->hous_type_id, 'template_floor_id' => (int) $floor->id,
                'fingerprint' => $expectedFingerprint, 'created_at' => now()->toIso8601String(),
                'plans' => WindowPlan::query()->whereIn('hash', $hashes)->get()->toArray(),
                'windows' => WindowPlanWindow::query()->whereIn('plan_hash', $hashes)->get()->toArray(),
            ];
            $filename = 'windows-v2-group-backups/house-' . $floor->hous_type_id . '-' . now()->format('Ymd-His')
                . '-' . Str::random(10) . '.json';
            try {
                $ok = Storage::disk('local')->put($filename, json_encode($before, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
                if (!$ok) throw new \RuntimeException('Failed to write backup');
            } catch (\Throwable $e) {
                $this->fail('Не удалось создать резервную копию разметки. Ничего не изменено.');
            }

            $copied = 0;
            foreach ($mapByHash as $hash => $targetMap) {
                if ($hash === $source['planHash']) continue;
                WindowPlanWindow::query()->where('plan_hash', $hash)
                    ->whereIn('contour_hash', array_values($targetMap))->delete();
                $bulk = [];
                $now = now();
                foreach ($sourceMap as $shapeKey => $sourceContour) {
                    foreach ($sourceRows->get($sourceContour, collect()) as $window) {
                        $bulk[] = [
                            'plan_hash' => $hash, 'contour_hash' => $targetMap[$shapeKey],
                            'x1' => $window->x1, 'y1' => $window->y1,
                            'x2' => $window->x2, 'y2' => $window->y2,
                            'nx' => $window->nx, 'ny' => $window->ny,
                            'kind' => $window->kind, 'source' => WindowPlanWindow::MANUAL,
                            'created_at' => $now, 'updated_at' => $now,
                        ];
                    }
                }
                foreach (array_chunk($bulk, 200) as $chunk) WindowPlanWindow::query()->insert($chunk);
                $copied += count($bulk);
            }
            // A single group-wide review stamp. Subsequent edits revoke all linked
            // approvals via invalidateLinkedReview(), but never delete other windows.
            $stamp = now();
            WindowPlan::query()->whereIn('hash', $hashes)->update([
                'status' => WindowPlan::REVIEWED,
                'reviewed_at' => $stamp,
                'reviewed_by' => $reviewer,
            ]);
            return [
                'reviewed' => count($members), 'copied' => $copied,
                'floors' => array_values(array_map(static fn (array $m): array => [
                    'id' => $m['id'], 'entrance' => $m['entrance'], 'floor' => $m['floor'],
                ], $members)),
                'backup' => Storage::disk('local')->path($filename),
            ];
        }, 2);
    }

    /**
     * Read-only, per-destination safety assessment for the confirmation screen.
     * The writer performs all these checks AGAIN under transaction and row locks.
     * Statuses: same, auto_replace (requires separate opt-in), blocked.
     */
    private function assessTargets(array $sourceGeometry, array $members, Floor $sourceFloor): array
    {
        $result = [];
        $sourceMember = null;
        foreach ($members as $m) {
            if ($m['id'] === (int) $sourceFloor->id) $sourceMember = $m;
        }
        if (!$sourceMember || !$sourceMember['ready']) return $result;
        try {
            $sourceMap = $this->contourMap($sourceGeometry);
            $sourceRings = $this->w21Rings($sourceGeometry);
            $sourceHash = $sourceMember['planHash'];
            $state = $this->windows->floorState($sourceFloor);
            $sourcePlan = $state['plan'];
            foreach ($sourceMap as $contour) {
                if (!in_array($contour, $sourcePlan->contours ?? [], true)) {
                    return $result;
                }
            }
            $sourceRows = WindowPlanWindow::query()->where('plan_hash', $sourceHash)
                ->whereIn('contour_hash', array_values($sourceMap))->get()->groupBy('contour_hash');
            $groupIds = array_column($members, 'id');
            foreach ($members as $m) {
                if ($m['id'] === (int) $sourceFloor->id) continue;
                $id = $m['id'];
                $blocked = static fn (string $reason): array => ['assessment' => 'blocked', 'reason' => $reason];
                if (!$m['ready']) {
                    $result[$id] = $blocked('План не рассчитан или устарел.');
                    continue;
                }
                if ($m['planHash'] === $sourceHash) {
                    $result[$id] = ['assessment' => 'same', 'reason' => 'Один и тот же файл плана: окна уже общие.'];
                    continue;
                }
                if (WindowFloorPlan::query()->where('plan_hash', $m['planHash'])
                    ->whereNotIn('floor_id', $groupIds)->exists()) {
                    $result[$id] = $blocked('Файл используется этажами вне совпадающей группы.');
                    continue;
                }
                $targetState = $this->windows->floorState(Floor::findOrFail($id));
                $targetPlan = $targetState['plan'];
                if ($targetPlan->scale <= 0 || $sourcePlan->scale <= 0 ||
                    abs((float) $targetPlan->scale / (float) $sourcePlan->scale - 1) > 0.03 ||
                    (int) $targetPlan->width !== (int) $sourcePlan->width ||
                    (int) $targetPlan->height !== (int) $sourcePlan->height) {
                    $result[$id] = $blocked('Масштаб или размеры изображения отличаются.');
                    continue;
                }
                $map = $this->contourMap($m['geometry']);
                if (array_keys($map) !== array_keys($sourceMap) ||
                    $this->w21Rings($m['geometry']) !== $sourceRings) {
                    $result[$id] = $blocked('Схема похожа, но координаты контуров отличаются.');
                    continue;
                }
                foreach ($map as $contour) {
                    if (!in_array($contour, $targetPlan->contours ?? [], true)) {
                        $result[$id] = $blocked('Не все контуры целевого плана обработаны поиском.');
                        continue 2;
                    }
                }
                $targetRows = WindowPlanWindow::query()->where('plan_hash', $m['planHash'])
                    ->whereIn('contour_hash', array_values($map))->get()->groupBy('contour_hash');
                $same = true;
                foreach ($sourceMap as $shapeKey => $sourceContour) {
                    if ($this->signatures($sourceRows->get($sourceContour, collect())) !==
                        $this->signatures($targetRows->get($map[$shapeKey], collect()))) {
                        $same = false;
                        break;
                    }
                }
                if ($same) {
                    $result[$id] = ['assessment' => 'same', 'reason' => 'Окна и направления совпадают; перезапись не нужна.'];
                } else {
                    $manual = $targetRows->flatten(1)->contains(
                        static fn (WindowPlanWindow $w): bool => $w->source === WindowPlanWindow::MANUAL
                    );
                    if ($targetPlan->status !== WindowPlan::AUTO || $manual) {
                        $result[$id] = $blocked('Окна отличаются, есть ручные правки или подтверждение. Защищено.');
                    } else {
                        $result[$id] = [
                            'assessment' => 'auto_replace',
                            'reason' => 'Автоматические окна отличаются. Замена — только с разрешения.',
                        ];
                    }
                }
            }
        } catch (\Throwable $e) {
            // A failed read-only preflight never blocks the editor itself.
            foreach ($members as $m) {
                if ($m['id'] !== (int) $sourceFloor->id) {
                    $result[$m['id']] = [
                        'assessment' => 'blocked', 'reason' => 'Предварительная проверка геометрии не удалась.',
                    ];
                }
            }
        }
        return $result;
    }

    /**
     * Explicit human review. With $sync=true, copies windows to unreviewed layouts of the
     * SAME house and confirms every compatible plan inside ONE DB transaction.
     *
     * If ANY destination has independently edited/approved, conflicting windows, changed
     * source images or unsafe contour correspondence, fail the whole operation (422).
     */
    public function review(Floor $floor, ?int $reviewedBy, bool $sync, bool $acceptAutoReplacement = false, array $selectedFloorIds = []): array
    {
        return DB::transaction(function () use ($floor, $reviewedBy, $sync, $acceptAutoReplacement, $selectedFloorIds): array {
            $sourceState = $this->windows->floorState($floor);
            if (!$sourceState || $sourceState['stale'] || !empty($sourceState['map']->error) || !$sourceState['plan']) {
                $this->fail('Исходный план изменился или не рассчитан. Сначала проверьте его.');
            }
            $sourceHash = $sourceState['plan']->hash;
            if (!$sync) {
                $this->windows->setReviewed($sourceHash, true, $reviewedBy);
                return ['reviewed' => 1, 'copied' => 0, 'floors' => []];
            }

            // Synchronization is a SECOND operation. It may not implicitly approve an
            // unreviewed source floor, even if the user tries the endpoint directly.
            if ($sourceState['plan']->status !== WindowPlan::REVIEWED) {
                $this->fail('Сначала сохраните проверку исходного этажа. Перенос — отдельное действие.');
            }
            $selectedFloorIds = array_values(array_unique(array_map('intval', $selectedFloorIds)));
            if (!$selectedFloorIds || in_array((int) $floor->id, $selectedFloorIds, true)) {
                $this->fail('Выберите хотя бы один другой этаж для синхронизации.');
            }
            $group = $this->describe($floor);
            if (empty($group['canSync'])) {
                $this->fail('Синхронизация недоступна: ' . ($group['reason'] ?? 'совпадений нет'));
            }
            $allMembers = $group['_members'];
            $sourceMember = null;
            $members = [];
            foreach ($allMembers as $member) {
                if ($member['id'] === (int) $floor->id) {
                    $sourceMember = $member;
                    $members[] = $member;
                } elseif (in_array($member['id'], $selectedFloorIds, true)) {
                    $members[] = $member;
                }
            }
            if (!$sourceMember || count($members) !== count($selectedFloorIds) + 1) {
                $this->fail('Один из выбранных этажей не принадлежит совпадающей группе.');
            }
            foreach ($members as $member) {
                if (!$member['ready']) {
                    $this->fail('Этаж ' . $member['entrance'] . '/' . $member['floor'] . ' не готов к переносу.');
                }
            }
            // Multiple floors can reference the same plan_hash. Never pretend to
            // target just one when changing its shared plan will affect both.
            $included = array_unique(array_column($members, 'planHash'));
            foreach ($allMembers as $member) {
                if ($member['planHash'] !== $sourceHash && in_array($member['planHash'], $included, true) &&
                    !in_array($member['id'], $selectedFloorIds, true)) {
                    $this->fail('Выбранный файл плана общий с ещё одним этажом. Выберите все этажи с этим файлом.');
                }
            }
            $membersByHash = [];
            foreach ($members as $member) {
                $membersByHash[$member['planHash']][] = $member;
            }
            $hashes = array_keys($membersByHash);
            sort($hashes, SORT_STRING);
            $locked = WindowPlan::query()->whereIn('hash', $hashes)->orderBy('hash')->lockForUpdate()->get()->keyBy('hash');
            if ($locked->count() !== count($hashes)) $this->fail('Один из планов отсутствует.');
            $membersIds = array_column($allMembers, 'id');
            foreach ($members as $member) {
                $actual = $this->windows->floorState(Floor::findOrFail($member['id']));
                if (!$actual || $actual['stale'] || !empty($actual['map']->error) ||
                    $actual['plan']?->hash !== $member['planHash']) {
                    $this->fail('Данные одного из этажей изменились во время проверки. Повторите операцию.');
                }
            }

            // window_plans are global by image hash; reject changes that could affect
            // a different house / a floor not belonging to this verified geometry group.
            $cross = WindowFloorPlan::query()->whereIn('plan_hash', $hashes)
                ->whereNotIn('floor_id', $membersIds)->first();
            if ($cross) $this->fail('Этот файл плана также используется за пределами группы. Синхронизация заблокирована для сохранности других этажей.');

            // Build a one-to-one apartment correspondence from the old SVG fingerprint.
            $sourceMap = $this->contourMap($sourceMember['geometry']);
            $sourceRings = $this->w21Rings($sourceMember['geometry']);
            $sourceContours = $locked[$sourceHash]->contours ?? [];
            foreach ($sourceMap as $contour) {
                if (!in_array($contour, $sourceContours, true)) {
                    $this->fail('Не все контуры исходного плана были обработаны поиском окон.');
                }
            }
            $sourceRows = WindowPlanWindow::query()->where('plan_hash', $sourceHash)
                ->whereIn('contour_hash', array_values($sourceMap))->orderBy('id')->get()->groupBy('contour_hash');
            $copied = 0;
            foreach ($membersByHash as $targetHash => $variants) {
                if ($targetHash === $sourceHash) continue;
                $targetPlan = $locked[$targetHash];
                $targetMap = null;
                foreach ($variants as $variant) {
                    $map = $this->contourMap($variant['geometry']);
                    if (array_keys($map) !== array_keys($sourceMap) ||
                        $this->w21Rings($variant['geometry']) !== $sourceRings) {
                        $this->fail('Контуры квартир отличаются по геометрии W21. Синхронизация отменена.');
                    }
                    if ($targetMap !== null && $targetMap !== $map) {
                        $this->fail('Один файл используется с разными контурами квартир. Синхронизация отменена.');
                    }
                    $targetMap = $map;
                }
                if (!$targetMap) $this->fail('Не удалось сопоставить квартиры.');
                $targetContours = $targetPlan->contours ?? [];
                foreach ($targetMap as $contour) {
                    if (!in_array($contour, $targetContours, true)) {
                        $this->fail('Один из контуров целевого плана ещё не обработан поиском окон.');
                    }
                }
                $sourceScale = (float) $locked[$sourceHash]->scale;
                $targetScale = (float) $targetPlan->scale;
                if ($sourceScale <= 0 || $targetScale <= 0 || abs($targetScale / $sourceScale - 1) > 0.03 ||
                    (int) $targetPlan->width !== (int) $locked[$sourceHash]->width ||
                    (int) $targetPlan->height !== (int) $locked[$sourceHash]->height) {
                    $this->fail('Масштаб или размеры планов отличаются. Автоматический перенос окон запрещён.');
                }
                $targetRows = WindowPlanWindow::query()->where('plan_hash', $targetHash)
                    ->whereIn('contour_hash', array_values($targetMap))->get()->groupBy('contour_hash');
                $same = true;
                foreach ($sourceMap as $shapeKey => $srcContour) {
                    $dstContour = $targetMap[$shapeKey];
                    if ($this->signatures($sourceRows->get($srcContour, collect())) !==
                        $this->signatures($targetRows->get($dstContour, collect()))) {
                        $same = false;
                        break;
                    }
                }
                // Never silently overwrite manually edited or approved data on another image.
                $hasManualWindows = $targetRows->flatten(1)->contains(
                    static fn (WindowPlanWindow $w): bool => $w->source === WindowPlanWindow::MANUAL
                );
                if (!$same && ($targetPlan->status !== WindowPlan::AUTO || $hasManualWindows)) {
                    $v = $variants[0];
                    $this->fail('Этаж ' . $v['entrance'] . '/' . $v['floor'] .
                        ' уже редактировался или проверялся и отличается от исходного. Ничего не перезаписано.');
                }
                if (!$same && !$acceptAutoReplacement) {
                    $v = $variants[0];
                    $this->fail('Окна отличаются на этаже ' . $v['entrance'] . '/' . $v['floor'] .
                        '. Автоматическая замена отключена. Сверьте план и включите явное разрешение на замену автоматических окон.');
                }
                if (!$same) {
                    WindowPlanWindow::query()->where('plan_hash', $targetHash)
                        ->whereIn('contour_hash', array_values($targetMap))->delete();
                    $now = now();
                    $bulk = [];
                    foreach ($sourceMap as $shapeKey => $srcContour) {
                        foreach ($sourceRows->get($srcContour, collect()) as $win) {
                            $bulk[] = [
                                'plan_hash' => $targetHash, 'contour_hash' => $targetMap[$shapeKey],
                                'x1' => $win->x1, 'y1' => $win->y1, 'x2' => $win->x2, 'y2' => $win->y2,
                                'nx' => $win->nx, 'ny' => $win->ny, 'kind' => $win->kind,
                                'source' => WindowPlanWindow::MANUAL,
                                'created_at' => $now, 'updated_at' => $now,
                            ];
                        }
                    }
                    foreach (array_chunk($bulk, 200) as $chunk) WindowPlanWindow::query()->insert($chunk);
                    $copied += count($bulk);
                }
            }
            // One timestamp across the entire group lets subsequent edits invalidate only
            // confirmations created by THIS synchronization, without schema changes.
            WindowPlan::query()->whereIn('hash', $hashes)->update([
                'status' => WindowPlan::REVIEWED,
                'reviewed_at' => now(),
                'reviewed_by' => $reviewedBy,
            ]);
            return [
                'reviewed' => count($selectedFloorIds), 'copied' => $copied,
                'floors' => array_values(array_map(static fn (array $m): array => [
                    'id' => $m['id'], 'entrance' => $m['entrance'], 'floor' => $m['floor'],
                ], array_values(array_filter($members, static fn (array $m): bool => $m['id'] !== (int) $floor->id)))),
            ];
        }, 2);
    }

    /** Remove approval from the source and any plans approved in its explicit sync batch. */
    public function unreview(Floor $floor): array
    {
        return DB::transaction(function () use ($floor): array {
            $state = $this->windows->floorState($floor);
            if (!$state || !$state['plan']) $this->fail('План не найден.');
            $source = WindowPlan::query()->where('hash', $state['plan']->hash)->lockForUpdate()->firstOrFail();
            $stamp = $source->getRawOriginal('reviewed_at');
            $reviewer = $source->reviewed_by;
            $count = $this->invalidateLinkedReview($floor, $stamp, $reviewer);
            $this->windows->setReviewed($source->hash, false, null);
            return ['revoked' => $count + 1];
        }, 2);
    }

    /**
     * A subsequent manual edit of one synchronized floor invalidates confirmations
     * created in the same batch (same geometry, user and reviewed_at). It does not
     * erase windows or revoke separately approved plans.
     * Call BEFORE changing a reviewed floor; caller must wrap operation in a transaction.
     */
    public function invalidateLinkedReview(Floor $floor, ?string $timestamp, ?int $reviewerId): int
    {
        if (!$timestamp) return 0;
        $group = $this->describe($floor);
        if (empty($group['canSync'])) return 0;
        $currentHash = $this->windows->floorState($floor)['plan']?->hash;
        $others = [];
        foreach ($group['_members'] as $member) {
            if ($member['planHash'] !== $currentHash && $member['ready']) {
                $others[$member['planHash']] = true;
            }
        }
        if (!$others) return 0;
        return WindowPlan::query()->whereIn('hash', array_keys($others))
            ->where('status', WindowPlan::REVIEWED)
            ->where('reviewed_at', $timestamp)
            ->where('reviewed_by', $reviewerId)
            ->update(['status' => WindowPlan::EDITED, 'reviewed_at' => null, 'reviewed_by' => null]);
    }

    /** Extra safety: legacy fingerprint AND W21's actual chosen polygon must coincide. */
    private function w21Rings(array $geometry): array
    {
        $raw = Apartment::query()->whereIn('id', array_column($geometry['apartments'], 'apartmentId'))
            ->get(['id', 'svg_content'])->keyBy('id');
        $rings = [];
        foreach ($geometry['apartments'] as $apartment) {
            $poly = SvgOutline::parse($raw[$apartment['apartmentId']]?->svg_content);
            if (!$poly || isset($rings[$apartment['shapeKey']])) {
                $this->fail('Не удалось точно сопоставить W21-контуры.');
            }
            $rings[$apartment['shapeKey']] = $this->canonicalW21($poly);
        }
        ksort($rings, SORT_STRING);
        return $rings;
    }

    /** Rotation and winding invariant, but NOT translation/scale tolerant. */
    private function canonicalW21(array $poly): string
    {
        $tokens = array_map(static fn (array $v): string =>
            number_format((float) $v[0], 4, '.', '') . ',' .
            number_format((float) $v[1], 4, '.', ''), $poly);
        if (count($tokens) > 1 && $tokens[0] === $tokens[count($tokens) - 1]) array_pop($tokens);
        $variants = [];
        foreach ([$tokens, array_reverse($tokens)] as $direction) {
            for ($i = 0; $i < count($tokens); $i++) {
                $variants[] = implode(';', array_merge(array_slice($direction, $i), array_slice($direction, 0, $i)));
            }
        }
        sort($variants, SORT_STRING);
        return $variants[0] ?? '';
    }

    /** @return array<string,string> Map shapeKey => W21 contour_hash. */
    private function contourMap(array $geometry): array
    {
        $apartmentIds = array_column($geometry['apartments'], 'apartmentId');
        $raw = Apartment::query()->whereIn('id', $apartmentIds)->get(['id', 'svg_content'])->keyBy('id');
        $map = [];
        foreach ($geometry['apartments'] as $apartment) {
            $key = $apartment['shapeKey'];
            $poly = SvgOutline::parse($raw[$apartment['apartmentId']]?->svg_content);
            if (!$poly || isset($map[$key])) {
                $this->fail('Неоднозначная или нечитаемая геометрия квартиры. Синхронизация запрещена.');
            }
            $map[$key] = SvgOutline::hash($poly);
        }
        ksort($map, SORT_STRING);
        return $map;
    }

    /** Compare windows without requiring IDs or source flags to be equal. */
    private function signatures($rows): array
    {
        $out = [];
        foreach ($rows as $w) {
            $out[] = implode('|', [
                round((float) $w->x1, 2), round((float) $w->y1, 2),
                round((float) $w->x2, 2), round((float) $w->y2, 2),
                round((float) $w->nx, 3), round((float) $w->ny, 3), (string) $w->kind,
            ]);
        }
        sort($out, SORT_STRING);
        return $out;
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['windows' => $message]);
    }
}
