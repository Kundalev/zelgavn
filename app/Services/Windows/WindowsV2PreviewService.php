<?php

namespace App\Services\Windows;

use App\Models\Apartment;
use App\Models\Floor;
use App\Models\HousType;
use App\Models\WindowOrientation\HouseLayout;
use App\Models\Windows\WindowHouseSetting;
use App\Models\Windows\WindowPlanWindow;

/**
 * Read-only comparison of the actual W-21 windows against offline 3D genplan snapshots.
 * Important: genplan JSON is an independent, precomputed source, NOT recalculated
 * from WindowService. A mismatch or missing snapshot is explicitly reported.
 * This class does not create, update or recalculate any windows or house settings.
 */
class WindowsV2PreviewService
{
    public function __construct(private readonly WindowService $windows)
    {
    }

    public function forHouse(HousType $house): array
    {
        $floors = Floor::query()->where('hous_type_id', $house->id)
            ->orderBy('entrance_number')->orderBy('floor_number')->orderBy('id')
            ->get(['id', 'title', 'floor_number', 'entrance_number']);
        // Do NOT call WindowService::settings(): it returns a new, unsaved model if absent.
        $settings = WindowHouseSetting::query()->where('hous_type_id', $house->id)->first();
        $publicEnabled = (bool) HouseLayout::query()->where('house_id', $house->id)->value('is_public_enabled');
        $genplan = GenplanView::data($house);
        $image = $this->imageFor($genplan);

        if ($floors->isEmpty()) {
            return $this->response($house, $settings?->north, $publicEnabled, $image, []);
        }

        // Unlike floorReview(), include flats whose SVG outline is missing or unparsable.
        $apartments = Apartment::query()->whereIn('floor_id', $floors->pluck('id'))
            ->orderBy('id')->get(['id', 'floor_id', 'title', 'svg_content', 'is_disabled']);
        $apartmentsByFloor = $apartments->groupBy('floor_id');

        // Read only; the same floorState() and contour hashes as the current window editor.
        $states = [];
        $planHashes = [];
        foreach ($floors as $floor) {
            $states[$floor->id] = $this->windows->floorState($floor);
            $hash = $states[$floor->id]['plan']?->hash ?? null;
            if ($hash !== null) {
                $planHashes[$hash] = true;
            }
        }
        $windowsByContour = $planHashes
            ? WindowPlanWindow::query()->whereIn('plan_hash', array_keys($planHashes))->get()
                ->groupBy(static fn (WindowPlanWindow $w): string => $w->plan_hash . '|' . $w->contour_hash)
            : collect();

        $items = [];
        foreach ($floors as $floor) {
            $state = $states[$floor->id];
            $plan = $state['plan'] ?? null;
            $stale = (bool) ($state['stale'] ?? false);
            $floorUrl = route('admin.windows.floor', ['floor' => $floor->id]);
            foreach ($apartmentsByFloor->get($floor->id, collect()) as $apartment) {
                $number = preg_replace('/\D+/u', '', (string) $apartment->title) ?: '';
                // Keep window-detection problems separate from 3D-render coverage.
                // The legacy floor table reports the PLAN's state, not per-apartment health.
                $windowIssues = [];
                $viewIssues = [];
                $notes = [];
                $poly = SvgOutline::parse($apartment->svg_content);
                $hash = $poly ? SvgOutline::hash($poly) : null;
                if (!$poly) {
                    $windowIssues[] = 'Отсутствует корректный SVG-контур квартиры';
                }
                if (!$state || !$plan) {
                    $windowIssues[] = 'На этаже нет рассчитанного плана окон';
                } elseif ($stale) {
                    $windowIssues[] = 'План этажа изменился после расчёта';
                }

                if ($state && !empty($state['map']?->error)) {
                    $windowIssues[] = 'Ошибка обработки плана этажа: ' . $state['map']->error;
                }

                $sidesFound = [];
                $windowsCount = 0;
                $contourRead = false;
                if ($plan && $hash && !$stale) {
                    $contourRead = in_array($hash, $plan->contours ?? [], true);
                    if (!$contourRead) {
                        $windowIssues[] = 'Контур этой квартиры не был обработан текущим алгоритмом';
                    }
                    $rows = $windowsByContour->get($plan->hash . '|' . $hash, collect());
                    $windowsCount = $rows->count();
                    foreach ($rows as $window) {
                        if ($settings?->north !== null) {
                            $side = WindowService::side8(WindowService::bearing(
                                (float) $window->nx,
                                (float) $window->ny,
                                (float) $settings->north
                            ));
                            $sidesFound[$side] = true;
                        }
                    }
                    if ($windowsCount === 0) {
                        $windowIssues[] = 'В квартире не обнаружено окон текущим алгоритмом';
                    }
                }
                if ($settings?->north === null) {
                    $windowIssues[] = 'Север дома не задан — направление окон нельзя проверить';
                }

                $currentSides = array_values(array_filter(
                    WindowService::SIDES,
                    static fn (string $side): bool => isset($sidesFound[$side])
                ));

                // The render cannot be inferred from a 2D floor plan: do not fake it.
                // Number, floor, AND entrance must correspond to the precomputed snapshot.
                $snapshot = is_array($genplan) && isset($genplan['flats']) && is_array($genplan['flats'])
                    ? ($genplan['flats'][$number] ?? null) : null;
                $matches = is_array($snapshot)
                    && (int) ($snapshot['k'] ?? -1) === (int) $floor->floor_number
                    && (int) ($snapshot['e'] ?? -1) === (int) $floor->entrance_number
                    && isset($snapshot['ring'], $snapshot['wins'], $snapshot['sides'])
                    && is_array($snapshot['ring']) && is_array($snapshot['wins']) && is_array($snapshot['sides']);
                $gp = $matches ? [
                    'ring' => $snapshot['ring'],
                    'wins' => $snapshot['wins'],
                    'sides' => $snapshot['sides'],
                    'seen' => (bool) ($snapshot['seen'] ?? false),
                ] : null;

                if (!$gp) {
                    $viewIssues[] = $genplan
                        ? 'Квартира не сопоставлена с подготовленной геометрией генплана'
                        : 'Для дома нет подготовленной геометрии генплана';
                } elseif (!$image) {
                    $viewIssues[] = 'Изображение генплана отсутствует по ожидаемому пути';
                }

                $mappedSides = [];
                if ($gp) {
                    foreach ($gp['sides'] as $side) {
                        $key = $side['key'] ?? null;
                        if (is_numeric($key) && (int) $key >= 0 && (int) $key < 8) {
                            $mappedSides[WindowService::SIDES[(int) $key]] = true;
                        }
                    }
                }
                $missingOnMap = array_values(array_diff($currentSides, array_keys($mappedSides)));
                $oldOnly = array_values(array_diff(array_keys($mappedSides), $currentSides));
                $snapshotMismatch = $gp && $settings?->north !== null && ($missingOnMap || $oldOnly);
                if ($snapshotMismatch) {
                    $viewIssues[] = 'Направления сохранённой 3D-геометрии отличаются от актуального расчёта окон';
                }
                if ($apartment->is_disabled) {
                    $notes[] = 'Квартира отключена для публичного показа';
                }

                // The 3D file can contain windows, all marked invisible from its fixed camera.
                // This is not equivalent to W-21 detecting zero windows: distinguish the cases.
                $genplanWindowCount = $gp ? count($gp['wins']) : 0;
                $visibleGenplanWindows = 0;
                if ($gp) {
                    foreach ($gp['wins'] as $point) {
                        if (is_array($point) && !empty($point[2])) {
                            $visibleGenplanWindows++;
                        }
                    }
                }
                $seenOnRender = $gp && $gp['seen'] && $visibleGenplanWindows > 0;
                if ($gp && !$seenOnRender) {
                    $notes[] = 'У квартиры есть 3D-точки окон, но с текущего ракурса ни одно окно не видно. Это не означает, что алгоритм не нашёл окон.';
                }
                $windowsProblem = !$poly || !$plan || $stale || !$contourRead || $windowsCount === 0
                    || ($state && !empty($state['map']?->error));
                $genplanStatus = (!$gp || !$image) ? 'missing' : (
                    $snapshotMismatch ? 'mismatch' : ($seenOnRender ? 'visible' : 'hidden')
                );
                $windowStatus = $windowsProblem ? 'error' : ($settings?->north === null ? 'warning' : 'ok');
                // Green means both the window calculation AND the actual 3D view are ready.
                // Gray means a valid calculation, but the 3D camera does not see the windows.
                $status = ($windowsProblem || $genplanStatus === 'missing') ? 'error' : (
                    ($snapshotMismatch || $settings?->north === null) ? 'warning' : (
                        $genplanStatus === 'hidden' ? 'hidden' : 'ok'
                    )
                );
                $issues = array_merge($windowIssues, $viewIssues);
                $items[] = [
                    'id' => (int) $apartment->id,
                    'title' => (string) $apartment->title,
                    'number' => $number,
                    'floorId' => (int) $floor->id,
                    'floorNumber' => (int) $floor->floor_number,
                    'entrance' => $floor->entrance_number === null ? null : (int) $floor->entrance_number,
                    'disabled' => (bool) $apartment->is_disabled,
                    'status' => $status,
                    'windowStatus' => $windowStatus,
                    'genplanStatus' => $genplanStatus,
                    'issues' => $issues,
                    'windowIssues' => $windowIssues,
                    'viewIssues' => $viewIssues,
                    'notes' => $notes,
                    'floorPlanStatus' => $plan?->status,
                    'windowsCount' => $windowsCount,
                    'genplanWindowCount' => $genplanWindowCount,
                    'visibleGenplanWindows' => $visibleGenplanWindows,
                    // This is a live-visibility estimate; the diagram itself can be previewed even when off.
                    'wouldShowOnSite' => $publicEnabled && WindowService::enabled()
                        && $settings?->north !== null && $poly && $plan && !$stale
                        && $windowsCount > 0 && $gp !== null && $image !== null
                        && !$apartment->is_disabled,
                    'sides' => $currentSides,
                    'missingOnMap' => $missingOnMap,
                    'oldOnlyOnMap' => $oldOnly,
                    'genplan' => $gp,
                    'floorUrl' => $floorUrl,
                ];
            }
        }

        return $this->response($house, $settings?->north, $publicEnabled, $image, $items);
    }

    /** Image files are packaged in more than one public path; prefer the established public URL. */
    private function imageFor(?array $genplan): ?array
    {
        if (!is_array($genplan) || empty($genplan['image'])) {
            return null;
        }
        $width = (int) ($genplan['w'] ?? 0);
        $height = (int) ($genplan['h'] ?? 0);
        if ($width <= 0 || $height <= 0) {
            return null;
        }
        $basename = basename((string) $genplan['image']);
        $paths = [GenplanView::IMAGES . $basename, '/index2024/img/genplan-view/' . $basename];
        foreach ($paths as $path) {
            if (is_file(public_path(ltrim($path, '/')))) {
                return ['url' => $path, 'width' => $width, 'height' => $height];
            }
        }
        return null;
    }

    private function response(HousType $house, ?float $north, bool $publicEnabled, ?array $genplan, array $items): array
    {
        return [
            'ok' => true,
            'house' => ['id' => (int) $house->id, 'title' => (string) $house->title],
            'north' => $north,
            'publicEnabled' => $publicEnabled,
            'genplan' => $genplan,
            'apartments' => $items,
        ];
    }
}
