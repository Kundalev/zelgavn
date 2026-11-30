<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HousType;
use App\Http\Requests\Admin\WindowOrientation\StorePublicVisibilityRequest;
use App\Services\WindowOrientation\WindowOrientationLabService;
use App\Services\Windows\WindowsV2PreviewService;
use App\Services\Windows\WindowLayoutSynchronizer;
use Illuminate\Http\JsonResponse;

/** New admin pilot: read-only diagnostic GET, explicit POST for existing publication flag. */
class WindowsV2PreviewController extends Controller
{
    public function show(HousType $house, WindowsV2PreviewService $preview): JsonResponse
    {
        abort_unless(config('windows_v2.enabled', false), 404);

        return response()->json($preview->forHouse($house) + ['templates' => app(WindowLayoutSynchronizer::class)->templateOverview($house)])
            ->header('Cache-Control', 'private, no-store, max-age=0');
    }

    /** Changes only the existing publication flag; no geometry, north or windows are modified. */
    public function storeVisibility(
        StorePublicVisibilityRequest $request,
        HousType $house,
        WindowOrientationLabService $lab
    ): JsonResponse {
        abort_unless(config('windows_v2.enabled', false), 404);

        $result = $lab->savePublicVisibility(
            $house,
            (bool) $request->validated('public_enabled'),
            auth()->id()
        );

        return response()->json(['ok' => true, 'publicEnabled' => $result['publicEnabled']])
            ->header('Cache-Control', 'private, no-store, max-age=0');
    }
}
