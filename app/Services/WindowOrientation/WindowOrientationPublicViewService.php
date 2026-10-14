<?php

namespace App\Services\WindowOrientation;

use App\Models\Apartment;
use App\Models\Floor;
use App\Models\HousType;
use App\Models\WindowOrientation\EntranceConfig;
use App\Models\WindowOrientation\FloorConfig;
use App\Models\WindowOrientation\HouseLayout;
use App\Models\WindowOrientation\Result;
use Throwable;

class WindowOrientationPublicViewService
{
    public function __construct(
        private readonly FloorGeometryBuilder $geometryBuilder,
        private readonly PublicHouseFloorSliceBuilder $floorSliceBuilder,
        private readonly PublicApartmentViewPayloadBuilder $payloadBuilder
    ) {
    }

    public function forApartment(HousType $house, Floor $floor, Apartment $apartment): ?array
    {
        if ((int) $floor->hous_type_id !== (int) $house->id || (int) $apartment->floor_id !== (int) $floor->id) {
            return null;
        }

        $layout = HouseLayout::query()->where('house_id', $house->id)->first();
        if (!$layout?->is_public_enabled) {
            return null;
        }

        try {
            $horizontalLayers = data_get($layout->horizontal_layout_json, 'layers');
            $placement = $layout->map_placement_json;
            if (!is_array($horizontalLayers) || $horizontalLayers === [] || !is_array($placement)) {
                return null;
            }

            $entranceNumber = $floor->entrance_number === null || $floor->entrance_number === ''
                ? null
                : (int) $floor->entrance_number;
            $selectedEntranceKey = EntranceConfig::keyFor($entranceNumber);
            $houseFloors = Floor::query()
                ->where('hous_type_id', $house->id)
                ->with('apartmentsAll')
                ->get();
            $geometryCache = [];
            $geometryForFloor = function (Floor $geometryFloor) use ($house, &$geometryCache): array {
                $floorId = (int) $geometryFloor->id;
                if (!array_key_exists($floorId, $geometryCache)) {
                    $geometryCache[$floorId] = $this->geometryBuilder->build($house, $geometryFloor);
                }

                return $geometryCache[$floorId];
            };
            $slice = $this->floorSliceBuilder->build(
                $horizontalLayers,
                $houseFloors,
                max(1, (int) $floor->floor_number),
                $geometryForFloor
            );
            $layers = $slice['layers'];
            $selectedLayer = collect($layers)->first(
                static fn (array $layer): bool => (string) ($layer['entranceKey'] ?? '') === $selectedEntranceKey
            );
            if (!$selectedLayer
                || !($selectedLayer['activeAtLevel'] ?? false)
                || (int) ($selectedLayer['levelFloorId'] ?? 0) !== (int) $floor->id) {
                return null;
            }

            $selectedGeometry = $geometryForFloor($floor);
            $selectedReferenceViewBox = $selectedLayer['viewBox'];
            $selectedApartment = collect($selectedGeometry['apartments'] ?? [])->first(
                static fn (array $item): bool => (int) ($item['apartmentId'] ?? 0) === (int) $apartment->id
            );
            if (!$selectedApartment) {
                return null;
            }

            $floorConfig = FloorConfig::query()->where('house_id', $house->id)->where('floor_id', $floor->id)
                ->with(['results' => static fn ($query) => $query->where('apartment_id', $apartment->id)])
                ->first();
            /** @var Result|null $result */
            $result = $floorConfig?->results?->first();
            if (!$floorConfig
                || !$result
                || !hash_equals((string) $selectedGeometry['geometryHash'], (string) $floorConfig->geometry_hash)
                || !hash_equals((string) $selectedGeometry['geometryHash'], (string) $result->geometry_hash)) {
                return null;
            }

            $selectedViewBox = $selectedGeometry['viewBox'];
            $levelAlignment = is_array($selectedLayer['levelAlignment'] ?? null) ? $selectedLayer['levelAlignment'] : null;
            $directions = collect($result->results_json ?? [])->filter(static function (array $item): bool {
                return isset(
                    $item['midpoint']['x'],
                    $item['midpoint']['y'],
                    $item['normal']['x'],
                    $item['normal']['y']
                );
            })->map(function (array $item) use ($selectedViewBox, $selectedReferenceViewBox, $levelAlignment): array {
                $direction = [
                    'midpoint' => [
                        'x' => (float) $item['midpoint']['x'],
                        'y' => (float) $item['midpoint']['y'],
                    ],
                    'normal' => [
                        'x' => (float) $item['normal']['x'],
                        'y' => (float) $item['normal']['y'],
                    ],
                ];
                $rebased = $levelAlignment
                    ? $this->floorSliceBuilder->transformDirection($direction, $levelAlignment)
                    : $this->floorSliceBuilder->rebaseDirection($direction, $selectedViewBox, $selectedReferenceViewBox);

                return [
                    'direction' => (string) ($item['direction_8'] ?? ''),
                    'azimuth' => isset($item['azimuth']) ? (float) $item['azimuth'] : null,
                    'midpoint' => $rebased['midpoint'],
                    'normal' => $rebased['normal'],
                ];
            })->values()->all();
            $apartmentPolygons = collect($selectedApartment['polygons'] ?? [])->map(
                fn (array $polygon): array => $levelAlignment
                    ? $this->floorSliceBuilder->transformPoints($polygon['points'] ?? [], $levelAlignment)
                    : $this->floorSliceBuilder->rebasePoints(
                        $polygon['points'] ?? [],
                        $selectedViewBox,
                        $selectedReferenceViewBox
                    )
            )->filter(static fn (array $polygon): bool => $polygon !== [])->values()->all();

            return $this->payloadBuilder->build([
                'enabled' => true,
                'map' => $this->mapPayload($house),
                'placement' => $placement,
                'house' => [
                    'floorNumber' => $slice['floorNumber'],
                    'topFloorNumber' => $slice['topFloorNumber'],
                    'layers' => $layers,
                ],
                'apartment' => [
                    'id' => (int) $apartment->id,
                    'title' => (string) $apartment->title,
                    'entranceKey' => $selectedEntranceKey,
                    'floorNumber' => $slice['floorNumber'],
                    'topFloorNumber' => (int) $selectedLayer['topFloorNumber'],
                    'polygons' => $apartmentPolygons,
                    'directions' => $directions,
                ],
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
    }

    private function mapPayload(HousType $house): array
    {
        $mapPoint = $house->mapPoint()->first();
        $lat = data_get($mapPoint?->coordinates, 'lat');
        $lng = data_get($mapPoint?->coordinates, 'lng');

        return [
            'configured' => is_numeric($lat) && is_numeric($lng),
            'tileUrl' => '/assets/map/{z}/{x}x{y}.jpg',
            'imageWidth' => 12000,
            'imageHeight' => 4444,
            'minZoom' => 3,
            'maxZoom' => 7,
        ];
    }
}
