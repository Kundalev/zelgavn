<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\WindowOrientation\StoreCompassesRequest;
use App\Http\Requests\Admin\WindowOrientation\StoreHouseLayoutRequest;
use App\Http\Requests\Admin\WindowOrientation\StorePublicVisibilityRequest;
use App\Http\Requests\Admin\WindowOrientation\StoreWallMarksRequest;
use App\Models\Floor;
use App\Models\HousType;
use App\Services\WindowOrientation\StaleGeometryException;
use App\Services\WindowOrientation\WindowOrientationLabService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class WindowOrientationLabController extends Controller
{
    public function __construct(private readonly WindowOrientationLabService $lab)
    {
    }

    public function dashboard(HousType $house): JsonResponse
    {
        return $this->ok($this->lab->dashboard($house));
    }

    public function storeCompasses(StoreCompassesRequest $request, HousType $house): JsonResponse
    {
        return $this->ok($this->lab->saveCompass($house, (float) $request->validated('north_angle_deg'), auth()->id()));
    }

    public function storeHouseLayout(StoreHouseLayoutRequest $request, HousType $house): JsonResponse
    {
        return $this->ok($this->lab->saveHouseLayout($house, $request->validated(), auth()->id()));
    }

    public function storeVisibility(StorePublicVisibilityRequest $request, HousType $house): JsonResponse
    {
        return $this->ok($this->lab->savePublicVisibility(
            $house,
            (bool) $request->validated('public_enabled'),
            auth()->id()
        ));
    }

    public function editor(HousType $house, Floor $floor)
    {
        if ((int) $floor->hous_type_id !== (int) $house->id) {
            abort(404);
        }

        return view('admin.window-orientation-lab.editor', compact('house', 'floor'));
    }

    public function geometry(HousType $house, Floor $floor): JsonResponse
    {
        return $this->ok($this->lab->geometry($house, $floor));
    }

    public function storeMarks(StoreWallMarksRequest $request, HousType $house, Floor $floor): JsonResponse
    {
        try {
            return $this->ok($this->lab->saveMarks($house, $floor, $request->validated('geometry_hash'), $request->validated('marks')));
        } catch (StaleGeometryException $exception) {
            return $this->error($exception->getMessage(), Response::HTTP_CONFLICT);
        }
    }

    public function calculate(HousType $house, Floor $floor): JsonResponse
    {
        try {
            return $this->ok($this->lab->calculate($house, $floor));
        } catch (StaleGeometryException $exception) {
            return $this->error($exception->getMessage(), Response::HTTP_CONFLICT);
        }
    }

    public function resetFloor(HousType $house, Floor $floor): JsonResponse
    {
        return $this->ok($this->lab->resetFloor($house, $floor));
    }

    private function ok(array $data): JsonResponse
    {
        return response()->json(['ok' => true, 'data' => $data, 'errors' => []]);
    }

    private function error(string $message, int $status): JsonResponse
    {
        return response()->json(['ok' => false, 'data' => null, 'errors' => [['message' => $message]]], $status);
    }
}
