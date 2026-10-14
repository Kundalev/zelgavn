<?php

namespace App\Services\WindowOrientation;

use App\Models\Floor;
use App\Models\HousType;
use App\Models\WindowOrientation\EntranceConfig;
use App\Models\WindowOrientation\FloorConfig;
use App\Models\WindowOrientation\HouseLayout;
use App\Models\WindowOrientation\Result;
use App\Models\WindowOrientation\WallMark;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class WindowOrientationLabService
{
    private const HOUSE_COMPASS_KEY = 'house';

    public function __construct(
        private readonly FloorGeometryBuilder $geometryBuilder,
        private readonly OrientationCalculator $orientationCalculator,
        private readonly LayoutGroupStatusService $layoutGroupStatusService,
        private readonly FloorPreviewBuilder $floorPreviewBuilder
    ) {
    }

    public function dashboard(HousType $house): array
    {
        $floors = $house->floors()->withCount('apartmentsAll')
            ->orderBy('entrance_number')->orderBy('floor_number')->orderBy('id')->get();
        $entranceConfigs = EntranceConfig::query()->where('house_id', $house->id)->get()->keyBy('entrance_key');
        $houseCompass = $entranceConfigs->get(self::HOUSE_COMPASS_KEY);
        $floorConfigs = FloorConfig::query()->where('house_id', $house->id)
            ->with(['wallMarks', 'results'])->withCount(['wallMarks', 'results'])->get()->keyBy('floor_id');
        $houseLayout = HouseLayout::query()->where('house_id', $house->id)->first();

        $entrances = [];
        $allFloorItems = [];
        foreach ($floors->groupBy(fn (Floor $floor): string => EntranceConfig::keyFor($this->entranceNumber($floor))) as $key => $entranceFloors) {
            $entranceNumber = $this->entranceNumber($entranceFloors->first());
            $floorItems = [];
            $entranceGeometries = [];
            foreach ($entranceFloors as $floor) {
                $stored = $floorConfigs->get($floor->id);
                try {
                    $geometry = $this->geometryBuilder->build($house, $floor);
                    $entranceGeometries[(int) $floor->id] = $geometry;
                    $validCount = count($geometry['apartments']);
                    $errorCount = count($geometry['diagnostics']);
                    $currentHash = $geometry['geometryHash'];
                    $layoutFingerprint = $errorCount === 0 ? $geometry['layoutFingerprint'] : null;
                    $geometryStatus = $errorCount === 0 ? 'valid' : ($validCount > 0 ? 'partial' : 'error');
                    $preview = $this->floorPreviewBuilder->build(
                        $geometry,
                        $stored?->wallMarks?->toArray() ?? [],
                        $stored?->results?->map(static fn (Result $result): array => [
                            'apartment_id' => (int) $result->apartment_id,
                            'results_json' => $result->results_json,
                        ])?->values()?->all() ?? []
                    );
                } catch (Throwable $exception) {
                    $validCount = 0;
                    $errorCount = (int) $floor->apartments_all_count;
                    $currentHash = null;
                    $layoutFingerprint = null;
                    $geometryStatus = 'error';
                    $preview = null;
                }
                $floorItem = [
                    'id' => (int) $floor->id,
                    'title' => (string) $floor->title,
                    'entranceNumber' => $entranceNumber,
                    'entranceLabel' => $entranceNumber === null ? 'Без номера подъезда' : 'Подъезд ' . $entranceNumber,
                    'floorNumber' => $floor->floor_number === null ? null : (int) $floor->floor_number,
                    'apartmentCount' => (int) $floor->apartments_all_count,
                    'validApartmentCount' => $validCount,
                    'geometryErrorCount' => $errorCount,
                    'geometryStatus' => $geometryStatus,
                    'geometryHash' => $currentHash,
                    'layoutFingerprint' => $layoutFingerprint,
                    'storedGeometryHash' => $stored?->geometry_hash,
                    'stale' => $stored !== null && $currentHash !== $stored->geometry_hash,
                    'status' => $stored?->status ?? 'new',
                    'markedWallCount' => (int) ($stored?->wall_marks_count ?? 0),
                    'calculatedApartmentCount' => (int) ($stored?->results_count ?? 0),
                    'preview' => $preview,
                ];
                $floorItems[] = $floorItem;
                $allFloorItems[] = $floorItem;
            }

            try {
                $alignments = PublicHouseFloorSliceBuilder::typicalFloorTransforms(
                    $entranceFloors,
                    static fn (Floor $floor): ?array => $entranceGeometries[(int) $floor->id] ?? null
                );
            } catch (Throwable $exception) {
                $alignments = [];
            }
            foreach ($floorItems as $index => $floorItem) {
                $floorItems[$index]['alignment'] = $alignments[$floorItem['id']] ?? null;
            }

            $entrances[] = [
                'entranceNumber' => $entranceNumber,
                'entranceKey' => $key,
                'label' => $entranceNumber === null ? 'Без номера подъезда' : 'Подъезд ' . $entranceNumber,
                'floorCount' => count($floorItems),
                'apartmentCount' => array_sum(array_column($floorItems, 'apartmentCount')),
                'floors' => $floorItems,
            ];
        }

        $legacyAngles = $entranceConfigs->except([self::HOUSE_COMPASS_KEY])->pluck('north_angle_deg')
            ->map(fn ($angle): float => (float) $angle)->unique()->values();
        $suggestedAngle = $houseCompass?->north_angle_deg;
        if ($suggestedAngle === null && $legacyAngles->count() === 1) {
            $suggestedAngle = $legacyAngles->first();
        }

        $layoutGroups = collect($allFloorItems)->filter(fn (array $item): bool => $item['layoutFingerprint'] !== null)
            ->groupBy('layoutFingerprint')->map(function ($group, string $fingerprint): array {
                $items = $group->values()->all();
                return [
                    'layoutFingerprint' => $fingerprint,
                    'floorCount' => count($items),
                    'representativeFloorId' => $items[0]['id'],
                    'representativeLabel' => $items[0]['entranceLabel'] . ' · ' . ($items[0]['title'] ?: 'Этаж ' . $items[0]['floorNumber']),
                    'floors' => $items,
                ] + $this->layoutGroupStatusService->summarize($items);
            })->values()->all();

        return [
            'house' => ['id' => (int) $house->id, 'title' => (string) $house->title],
            'map' => $this->houseMapPreview($house),
            'layout' => [
                'horizontal' => $houseLayout?->horizontal_layout_json,
                'mapPlacement' => $houseLayout?->map_placement_json,
                'publicEnabled' => (bool) ($houseLayout?->is_public_enabled ?? false),
                'updatedAt' => $houseLayout?->updated_at?->toAtomString(),
            ],
            'compass' => [
                'northAngleDeg' => $suggestedAngle,
                'configured' => $houseCompass !== null,
                'suggestedFromLegacy' => $houseCompass === null && $suggestedAngle !== null,
                'references' => $this->compassReferences($floors),
            ],
            'compassesComplete' => $houseCompass !== null,
            'entrances' => $entrances,
            'layoutGroups' => $layoutGroups,
        ];
    }

    public function saveHouseLayout(HousType $house, array $payload, ?int $userId): array
    {
        if (isset($payload['horizontal_layout'])) {
            $layers = $payload['horizontal_layout']['layers'] ?? [];
            $floorIds = collect($layers)->pluck('sourceFloorId')->map(static fn ($id): int => (int) $id)->unique()->values();
            $floors = Floor::query()->where('hous_type_id', $house->id)->whereIn('id', $floorIds)->get()->keyBy('id');
            if ($floors->count() !== $floorIds->count()) {
                throw ValidationException::withMessages(['horizontal_layout' => 'Один из этажей не принадлежит этому дому.']);
            }
            foreach ($layers as $layer) {
                $floor = $floors->get((int) $layer['sourceFloorId']);
                $geometry = $this->geometryBuilder->build($house, $floor);
                if (!hash_equals($geometry['geometryHash'], (string) $layer['geometryHash'])) {
                    throw ValidationException::withMessages(['horizontal_layout' => 'Схема этажа изменилась. Обновите данные дома и повторите сохранение.']);
                }
            }
        }

        $layout = DB::transaction(function () use ($house, $payload, $userId): HouseLayout {
            $layout = HouseLayout::query()->firstOrNew(['house_id' => $house->id]);
            if (!$layout->exists) {
                $layout->created_by = $userId;
            }
            if (array_key_exists('horizontal_layout', $payload)) {
                $layout->horizontal_layout_json = $payload['horizontal_layout'];
            }
            if (array_key_exists('map_placement', $payload)) {
                $layout->map_placement_json = $payload['map_placement'];
            }
            $layout->updated_by = $userId;
            $layout->save();

            return $layout->fresh();
        });

        return [
            'horizontal' => $layout->horizontal_layout_json,
            'mapPlacement' => $layout->map_placement_json,
            'updatedAt' => $layout->updated_at?->toAtomString(),
        ];
    }

    public function savePublicVisibility(HousType $house, bool $enabled, ?int $userId): array
    {
        $layout = DB::transaction(function () use ($house, $enabled, $userId): HouseLayout {
            $layout = HouseLayout::query()->firstOrNew(['house_id' => $house->id]);
            if (!$layout->exists) {
                $layout->created_by = $userId;
            }
            $layout->is_public_enabled = $enabled;
            $layout->updated_by = $userId;
            $layout->save();

            return $layout->fresh();
        });

        return [
            'publicEnabled' => (bool) $layout->is_public_enabled,
            'updatedAt' => $layout->updated_at?->toAtomString(),
        ];
    }

    private function houseMapPreview(HousType $house): array
    {
        $mapPoint = $house->relationLoaded('mapPoint')
            ? $house->getRelation('mapPoint')
            : $house->mapPoint()->first();
        $coordinates = $mapPoint?->coordinates;
        $coordinatesReal = $mapPoint?->coordinates_real;
        $lat = data_get($coordinates, 'lat');
        $lng = data_get($coordinates, 'lng');
        $configured = is_numeric($lat) && is_numeric($lng);
        $mainImage = $house->relationLoaded('mainImage')
            ? $house->getRelation('mainImage')
            : $house->mainImage()->first();

        return [
            'configured' => $configured,
            'lat' => $configured ? (float) $lat : null,
            'lng' => $configured ? (float) $lng : null,
            'pixelX' => is_numeric(data_get($coordinatesReal, 'x')) ? (float) data_get($coordinatesReal, 'x') : null,
            'pixelY' => is_numeric(data_get($coordinatesReal, 'y')) ? (float) data_get($coordinatesReal, 'y') : null,
            'tileUrl' => '/assets/map/{z}/{x}x{y}.jpg',
            'imageWidth' => 12000,
            'imageHeight' => 4444,
            'minZoom' => 3,
            'maxZoom' => 7,
            'initialZoom' => 7,
            'mainImageUrl' => $mainImage?->getUrl('index'),
        ];
    }

    public function saveCompass(HousType $house, float $northAngleDeg, ?int $userId): array
    {
        DB::transaction(function () use ($house, $northAngleDeg, $userId): void {
            $config = EntranceConfig::query()->firstOrNew([
                'house_id' => $house->id,
                'entrance_key' => self::HOUSE_COMPASS_KEY,
            ]);
            if (!$config->exists) {
                $config->created_by = $userId;
            }
            $config->fill([
                'entrance_number' => null,
                'north_angle_deg' => $northAngleDeg,
                'updated_by' => $userId,
            ])->save();

            $floorConfigs = FloorConfig::query()->where('house_id', $house->id)->with(['entranceConfig', 'wallMarks'])->get();
            foreach ($floorConfigs as $floorConfig) {
                $oldAngle = $floorConfig->entranceConfig?->north_angle_deg;
                if ($oldAngle === null || abs((float) $oldAngle - $northAngleDeg) > 0.0005) {
                    $floorConfig->results()->delete();
                    $floorConfig->status = $floorConfig->wallMarks->isEmpty() ? 'draft' : 'marked';
                    $floorConfig->calculated_at = null;
                }
                $floorConfig->entrance_config_id = $config->id;
                $floorConfig->save();
            }
        });

        return $this->dashboard($house);
    }

    public function saveMarks(HousType $house, Floor $floor, string $geometryHash, array $marks): array
    {
        $this->assertFloorOwnership($house, $floor);
        $geometry = $this->geometryBuilder->build($house, $floor);
        if (!hash_equals($geometry['geometryHash'], $geometryHash)) {
            throw new StaleGeometryException('Геометрия этажа изменилась. Обновите схему и повторите разметку.');
        }
        $compass = $this->houseCompass($house);
        $available = $this->segmentIndex($geometry);
        $selected = [];
        foreach ($marks as $mark) {
            $lookup = (int) $mark['apartment_id'] . ':' . strtolower((string) $mark['segment_key']);
            if (!isset($available[$lookup])) {
                throw ValidationException::withMessages(['marks' => "Сегмент {$lookup} отсутствует в текущей геометрии."]);
            }
            if (isset($selected[$lookup])) {
                throw ValidationException::withMessages(['marks' => "Сегмент {$lookup} передан дважды."]);
            }
            $selected[$lookup] = $available[$lookup];
        }

        $signatures = [];
        foreach ($selected as $item) {
            $signatures[] = $item['apartment']['shapeKey'] . ':' . strtolower($item['segment']['segment_key']);
        }
        $layoutGroup = $this->layoutGroup($house, $geometry['layoutFingerprint']);
        $saved = DB::transaction(function () use ($house, $floor, $compass, $layoutGroup, $signatures): array {
            $saved = [];
            foreach ($layoutGroup as $groupItem) {
                $targetGeometry = $groupItem['geometry'];
                $targetIndex = $this->shapeSegmentIndex($targetGeometry);
                $targetSelected = [];
                foreach ($signatures as $signature) {
                    if (!isset($targetIndex[$signature])) {
                        throw new StaleGeometryException('Одинаковая типовая схема содержит несовместимый сегмент. Обновите данные дома.');
                    }
                    $targetSelected[$signature] = $targetIndex[$signature];
                }

                $floorConfig = FloorConfig::query()->updateOrCreate(
                    ['floor_id' => $groupItem['floor']->id],
                    [
                        'house_id' => $house->id,
                        'entrance_config_id' => $compass->id,
                        'geometry_hash' => $targetGeometry['geometryHash'],
                        'calculation_version' => config('window_orientation_lab.calculation_version'),
                        'status' => 'marked',
                        'calculated_at' => null,
                    ]
                );
                $floorConfig->wallMarks()->delete();
                $floorConfig->results()->delete();
                foreach ($targetSelected as $item) {
                    WallMark::query()->create([
                        'floor_config_id' => $floorConfig->id,
                        'apartment_id' => $item['apartmentId'],
                        'apartment_svg_hash' => $item['svgHash'],
                        'segment_key' => $item['segment']['segment_key'],
                        'x1' => $item['segment']['x1'], 'y1' => $item['segment']['y1'],
                        'x2' => $item['segment']['x2'], 'y2' => $item['segment']['y2'],
                    ]);
                }
                $saved[] = ['floorId' => (int) $groupItem['floor']->id, 'floorConfigId' => (int) $floorConfig->id];
            }

            return $saved;
        });

        $source = collect($saved)->firstWhere('floorId', (int) $floor->id);
        return [
            'floorConfigId' => $source['floorConfigId'] ?? null,
            'geometryHash' => $geometry['geometryHash'],
            'markedWallCount' => count($selected),
            'layoutGroup' => ['floorCount' => count($saved), 'floorIds' => array_column($saved, 'floorId')],
        ];
    }

    public function calculate(HousType $house, Floor $floor): array
    {
        $this->assertFloorOwnership($house, $floor);
        $geometry = $this->geometryBuilder->build($house, $floor);
        $compass = $this->houseCompass($house);
        $group = $this->layoutGroup($house, $geometry['layoutFingerprint']);
        $calculated = DB::transaction(function () use ($house, $group, $compass): array {
            $items = [];
            foreach ($group as $groupItem) {
                $items[] = $this->calculateFloor($house, $groupItem['floor'], $groupItem['geometry'], $compass);
            }
            return $items;
        });
        $source = collect($calculated)->firstWhere('floorId', (int) $floor->id);

        return [
            'geometryHash' => $geometry['geometryHash'],
            'results' => $source['results'] ?? [],
            'errors' => $source['errors'] ?? [],
            'layoutGroup' => ['floorCount' => count($calculated), 'floorIds' => array_column($calculated, 'floorId')],
        ];
    }

    public function resetFloor(HousType $house, Floor $floor): array
    {
        $this->assertFloorOwnership($house, $floor);
        $geometry = $this->geometryBuilder->build($house, $floor);
        $floorIds = array_map(
            static fn (array $item): int => (int) $item['floor']->id,
            $this->layoutGroup($house, $geometry['layoutFingerprint'])
        );
        FloorConfig::query()->where('house_id', $house->id)->whereIn('floor_id', $floorIds)->delete();

        return ['floorId' => (int) $floor->id, 'reset' => true, 'layoutGroup' => ['floorCount' => count($floorIds), 'floorIds' => $floorIds]];
    }

    public function geometry(HousType $house, Floor $floor): array
    {
        $this->assertFloorOwnership($house, $floor);
        $geometry = $this->geometryBuilder->build($house, $floor);
        $layoutGroup = $this->layoutGroup($house, $geometry['layoutFingerprint']);
        $config = FloorConfig::query()->where('house_id', $house->id)->where('floor_id', $floor->id)
            ->with(['wallMarks', 'results'])->first();
        $geometry['saved'] = [
            'status' => $config?->status,
            'geometryHash' => $config?->geometry_hash,
            'stale' => $config !== null && $config->geometry_hash !== $geometry['geometryHash'],
            'marks' => $config?->wallMarks?->map(fn (WallMark $mark): array => [
                'apartment_id' => (int) $mark->apartment_id,
                'segment_key' => $mark->segment_key,
            ])->values()->all() ?? [],
            'results' => $config?->results?->mapWithKeys(fn (Result $result): array => [(int) $result->apartment_id => $result->results_json])->all() ?? [],
        ];
        $geometry['layoutGroup'] = [
            'floorCount' => count($layoutGroup),
            'floors' => array_map(fn (array $item): array => [
                'id' => (int) $item['floor']->id,
                'title' => (string) $item['floor']->title,
                'entranceNumber' => $this->entranceNumber($item['floor']),
                'floorNumber' => $item['floor']->floor_number === null ? null : (int) $item['floor']->floor_number,
            ], $layoutGroup),
        ];

        return $geometry;
    }

    private function assertFloorOwnership(HousType $house, Floor $floor): void
    {
        if ((int) $floor->hous_type_id !== (int) $house->id) {
            abort(404);
        }
    }

    private function houseCompass(HousType $house): EntranceConfig
    {
        return EntranceConfig::query()->where('house_id', $house->id)
            ->where('entrance_key', self::HOUSE_COMPASS_KEY)->firstOrFail();
    }

    private function entranceNumber(Floor $floor): ?int
    {
        return $floor->entrance_number === null || $floor->entrance_number === '' ? null : (int) $floor->entrance_number;
    }

    private function segmentIndex(array $geometry): array
    {
        $index = [];
        foreach ($geometry['apartments'] as $apartment) {
            foreach ($apartment['segments'] as $segment) {
                $index[$apartment['apartmentId'] . ':' . strtolower($segment['segment_key'])] = [
                    'apartmentId' => $apartment['apartmentId'],
                    'svgHash' => $apartment['svgHash'],
                    'apartment' => $apartment,
                    'segment' => $segment,
                ];
            }
        }

        return $index;
    }

    private function shapeSegmentIndex(array $geometry): array
    {
        $index = [];
        foreach ($geometry['apartments'] as $apartment) {
            foreach ($apartment['segments'] as $segment) {
                $key = $apartment['shapeKey'] . ':' . strtolower($segment['segment_key']);
                if (isset($index[$key])) {
                    throw new StaleGeometryException('В типовой схеме найдены две квартиры с полностью совпадающими координатами.');
                }
                $index[$key] = [
                    'apartmentId' => $apartment['apartmentId'],
                    'svgHash' => $apartment['svgHash'],
                    'apartment' => $apartment,
                    'segment' => $segment,
                ];
            }
        }

        return $index;
    }

    private function layoutGroup(HousType $house, string $layoutFingerprint): array
    {
        $group = [];
        foreach ($house->floors()->orderBy('entrance_number')->orderBy('floor_number')->orderBy('id')->get() as $candidate) {
            try {
                $geometry = $this->geometryBuilder->build($house, $candidate);
                if ($geometry['diagnostics'] === [] && hash_equals($layoutFingerprint, $geometry['layoutFingerprint'])) {
                    $group[] = ['floor' => $candidate, 'geometry' => $geometry];
                }
            } catch (Throwable) {
                // An invalid unrelated floor must not block work with the selected layout group.
            }
        }

        if ($group === []) {
            throw new StaleGeometryException('Не удалось найти этажи с выбранной типовой схемой.');
        }

        return $group;
    }

    private function calculateFloor(HousType $house, Floor $floor, array $geometry, EntranceConfig $compass): array
    {
        $floorConfig = FloorConfig::query()->where('house_id', $house->id)->where('floor_id', $floor->id)->firstOrFail();
        if (!hash_equals((string) $floorConfig->geometry_hash, $geometry['geometryHash'])) {
            throw new StaleGeometryException('Сохранённая разметка устарела: геометрия этажа изменилась.');
        }
        if ((int) $floorConfig->entrance_config_id !== (int) $compass->id) {
            throw new StaleGeometryException('Компас дома изменился. Сохраните разметку заново.');
        }

        $available = $this->segmentIndex($geometry);
        $resultsByApartment = [];
        $errors = [];
        foreach ($floorConfig->wallMarks()->orderBy('apartment_id')->orderBy('id')->get()->groupBy('apartment_id') as $apartmentId => $marks) {
            try {
                $items = [];
                foreach ($marks as $mark) {
                    $lookup = (int) $apartmentId . ':' . strtolower($mark->segment_key);
                    if (!isset($available[$lookup])) {
                        throw new StaleGeometryException("Сегмент {$lookup} больше не существует.");
                    }
                    $source = $available[$lookup];
                    $polygon = $this->polygonForSegment($source['apartment'], $mark->segment_key);
                    $calculated = $this->orientationCalculator->calculate(
                        $polygon['points'],
                        $source['segment'],
                        (float) $compass->north_angle_deg,
                        (float) $geometry['tolerance']
                    );
                    $items[] = ['segment_key' => $mark->segment_key] + $calculated;
                }
                $resultsByApartment[(int) $apartmentId] = $items;
            } catch (Throwable $exception) {
                $errors[] = ['apartmentId' => (int) $apartmentId, 'message' => $exception->getMessage()];
            }
        }

        foreach ($resultsByApartment as $apartmentId => $items) {
            Result::query()->updateOrCreate(
                ['floor_config_id' => $floorConfig->id, 'apartment_id' => $apartmentId],
                [
                    'results_json' => $items,
                    'geometry_hash' => $geometry['geometryHash'],
                    'calculation_version' => config('window_orientation_lab.calculation_version'),
                ]
            );
        }
        if ($errors !== []) {
            Result::query()->where('floor_config_id', $floorConfig->id)
                ->whereIn('apartment_id', array_column($errors, 'apartmentId'))->delete();
        }
        $floorConfig->update([
            'status' => $errors === [] ? 'calculated' : 'partial',
            'calculated_at' => now(),
            'calculation_version' => config('window_orientation_lab.calculation_version'),
        ]);

        return ['floorId' => (int) $floor->id, 'results' => $resultsByApartment, 'errors' => $errors];
    }

    private function polygonForSegment(array $apartment, string $segmentKey): array
    {
        foreach ($apartment['polygons'] as $polygon) {
            foreach ($polygon['segments'] as $segment) {
                if (hash_equals($segment['segment_key'], $segmentKey)) {
                    return $polygon;
                }
            }
        }
        throw new StaleGeometryException('Не найден полигон сохранённого сегмента.');
    }

    private function compassReferences($floors): array
    {
        $references = [];
        foreach ($floors as $floor) {
            try {
                $image = $floor->compassImage()->first();
                if ($image) {
                    $references[] = ['floorId' => (int) $floor->id, 'floorTitle' => (string) $floor->title, 'url' => $image->getUrl('compass', $floor)];
                }
            } catch (Throwable) {
                // A missing legacy compass must not block the isolated laboratory.
            }
        }

        return $references;
    }
}
