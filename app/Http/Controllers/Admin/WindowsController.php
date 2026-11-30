<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Apartment;
use App\Models\Floor;
use App\Models\HousType;
use App\Models\Windows\WindowFloorPlan;
use App\Models\Windows\WindowPlanWindow;
use App\Models\Windows\WindowPlan;
use App\Services\Windows\SvgOutline;
use App\Services\Windows\WindowService;
use App\Services\Windows\WindowLayoutSynchronizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** W-13: the north of a house, its entrances' side labels, reading the windows and the floor review screen. */
class WindowsController extends Controller
{
    public function __construct(private readonly WindowService $windows)
    {
    }

    public function storeSettings(Request $request, HousType $house): JsonResponse
    {
        $data = $request->validate([
            'north' => ['nullable', 'numeric', 'min:0', 'max:360'],
            'labels' => ['nullable', 'array'],
            'labels.*' => ['array'],
            'labels.*.*' => ['nullable', 'string', 'max:60'],
        ]);
        $settings = $this->windows->settings($house);
        $settings->north = isset($data['north']) && $data['north'] !== '' ? fmod((float) $data['north'], 360) : null;
        // W-20: the form has no labels' inputs any more (owner 28.10: «Да, скрыть») and sends none - then the stored ones stay
        if (empty($data['labels'])) {
            $settings->save();
            return response()->json(['ok' => true, 'north' => $settings->north, 'labels' => $settings->labels]);
        }
        $labels = [];
        foreach ($data['labels'] as $entrance => $sides) {
            foreach (WindowService::QUARTERS as $q) {
                $v = trim((string) ($sides[$q] ?? ''));
                if ($v !== '') {
                    $labels[(string) $entrance][$q] = $v;
                }
            }
        }
        $settings->labels = $labels ?: null;
        $settings->save();
        return response()->json(['ok' => true, 'north' => $settings->north, 'labels' => $settings->labels]);
    }

    public function compute(Request $request, HousType $house): JsonResponse
    {
        $stats = $this->windows->computeHouse($house, $request->boolean('force'));
        return response()->json(['ok' => true, 'stats' => $stats, 'floors' => $this->windows->houseOverview($house)]);
    }

    public function floor(Floor $floor)
    {
        $house = HousType::findOrFail($floor->hous_type_id);
        return view('admin.windows.floor', [
            'floor' => $floor,
            'house' => $house,
            'payload' => $this->windows->floorReview($floor),
            'layoutGroup' => request()->query('from') === 'windows-v2'
                ? app(WindowLayoutSynchronizer::class)->describe($floor) : null,
            'siblings' => Floor::where('hous_type_id', $house->id)->orderBy('entrance_number')->orderBy('floor_number')->get(['id', 'title', 'slug', 'entrance_number', 'floor_number']),
            'breadcrumbs' => false,
        ]);
    }

    public function floorData(Floor $floor): JsonResponse
    {
        return response()->json($this->windows->floorReview($floor));
    }

    public function computeFloor(Request $request, Floor $floor): JsonResponse
    {
        // a floor is read with its house: the scale of a storey is checked against its entrance's others
        $house = HousType::findOrFail($floor->hous_type_id);
        $plan = $request->boolean('force') ? WindowFloorPlan::where('floor_id', $floor->id)->value('plan_hash') : null;
        $old = $plan ? WindowPlan::query()->where('hash', $plan)->first() : null;
        $stamp = $old?->status === WindowPlan::REVIEWED ? $old->getRawOriginal('reviewed_at') : null;
        $reviewer = $old?->reviewed_by;
        $stats = $this->windows->computeHouse($house, false, null, $plan);
        if ($stamp && $plan) {
            app(WindowLayoutSynchronizer::class)->invalidateLinkedReview($floor, $stamp, $reviewer);
        }
        return response()->json(['ok' => true, 'stats' => $stats, 'review' => $this->windows->floorReview($floor)]);
    }

    public function flip(Request $request, Floor $floor, WindowPlanWindow $window): JsonResponse
    {
        $this->assertOnFloor($floor, $window->plan_hash);
        $this->applyManualChange($request, $floor, $window->plan_hash, fn () => $this->windows->flip($window));
        return response()->json($this->windows->floorReview($floor));
    }

    public function remove(Request $request, Floor $floor, WindowPlanWindow $window): JsonResponse
    {
        $this->assertOnFloor($floor, $window->plan_hash);
        $this->applyManualChange($request, $floor, $window->plan_hash, fn () => $this->windows->remove($window));
        return response()->json($this->windows->floorReview($floor));
    }

    public function add(Request $request, Floor $floor): JsonResponse
    {
        $data = $request->validate([
            'apartment_id' => ['required', 'integer'],
            'a' => ['required', 'array', 'size:2'],
            'a.*' => ['numeric'],
            'b' => ['required', 'array', 'size:2'],
            'b.*' => ['numeric'],
        ]);
        $plan = WindowFloorPlan::where('floor_id', $floor->id)->value('plan_hash');
        abort_unless($plan, 422, 'Этаж ещё не посчитан.');
        $apartment = Apartment::where('floor_id', $floor->id)->findOrFail($data['apartment_id']);
        $poly = SvgOutline::parse($apartment->svg_content);
        abort_unless($poly, 422, 'У квартиры нет контура.');
        $this->applyManualChange(
            $request,
            $floor,
            $plan,
            fn () => $this->windows->add($plan, $poly, array_map('floatval', $data['a']), array_map('floatval', $data['b']))
        );
        return response()->json($this->windows->floorReview($floor));
    }

    public function reviewed(Request $request, Floor $floor): JsonResponse
    {
        $plan = WindowFloorPlan::where('floor_id', $floor->id)->value('plan_hash');
        abort_unless($plan, 422, 'Этаж ещё не посчитан.');
        // Windows 2.0: one confirmation applies the chosen source template to
        // the WHOLE geometry group. No per-floor checkboxes or partial transfers.
        if ($request->boolean('reviewed') && $request->boolean('template_group') &&
            $request->query('from') === 'windows-v2') {
            $data = $request->validate([
                'expected_fingerprint' => ['required', 'string', 'size:64'],
                'expected_plan_hash' => ['required', 'string', 'size:40'],
            ]);
            $synced = app(WindowLayoutSynchronizer::class)->approveTemplate(
                $floor, auth()->id(), $data['expected_fingerprint'], $data['expected_plan_hash']
            );
            return response()->json(['review' => $this->windows->floorReview($floor), 'layoutSync' => $synced]);
        }
        if (!$request->boolean('reviewed') && $request->query('from') === 'windows-v2') {
            $sync = app(WindowLayoutSynchronizer::class)->unreview($floor);
            return response()->json(['review' => $this->windows->floorReview($floor), 'layoutSync' => $sync]);
        }
        $this->windows->setReviewed($plan, $request->boolean('reviewed'), auth()->id());
        return response()->json($this->windows->floorReview($floor));
    }

    /**
     * Only the explicit Windows 2.0 flow confirms a successful manual edit as reviewed.
     * The legacy editor retains its original AUTO -> EDITED behaviour.
     * Both writes are atomic: a failed review cannot leave a partially saved edit.
     */
    private function applyManualChange(Request $request, Floor $floor, string $planHash, callable $change): void
    {
        $v2 = $request->query('from') === 'windows-v2';
        $autoReview = !$v2 && $request->query('review_after_edit') === '1';
        // Any UI can change a plan that was approved in a group. Revoke only
        // approvals from the same sync batch; preserve all actual windows.
        $current = WindowPlan::query()->where('hash', $planHash)->first();
        if (!$v2 && !$autoReview && $current?->status !== WindowPlan::REVIEWED) {
            $change();
            return;
        }
        DB::transaction(function () use ($floor, $planHash, $change, $autoReview): void {
            $plan = WindowPlan::query()->where('hash', $planHash)->lockForUpdate()->first();
            $stamp = $plan?->status === WindowPlan::REVIEWED ? $plan->getRawOriginal('reviewed_at') : null;
            $reviewerId = $plan?->reviewed_by;
            $change();
            if ($stamp) {
                app(WindowLayoutSynchronizer::class)->invalidateLinkedReview($floor, $stamp, $reviewerId);
            }
            if ($autoReview) {
                $this->windows->setReviewed($planHash, true, auth()->id());
            }
        });
    }

    private function assertOnFloor(Floor $floor, string $planHash): void
    {
        abort_unless(WindowFloorPlan::where('floor_id', $floor->id)->value('plan_hash') === $planHash, 404);
    }
}
