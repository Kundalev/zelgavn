<?php

namespace App\Services\WindowOrientation;

use App\Models\Floor;
use App\Models\WindowOrientation\EntranceConfig;
use Illuminate\Support\Collection;
use Throwable;

final class PublicHouseFloorSliceBuilder
{
    private const SAME_AREA = 0.05;

    public function build(
        array $savedLayers,
        iterable $houseFloors,
        int $selectedFloorNumber,
        callable $geometryForFloor
    ): array {
        if ($savedLayers === [] || $selectedFloorNumber < 1) {
            throw new CalculationException('The public house floor slice is incomplete.');
        }

        $floors = collect($houseFloors)->values();
        if ($floors->isEmpty()) {
            throw new CalculationException('The house has no floors.');
        }

        $globalTopFloorNumber = max(1, (int) $floors->max(
            static fn (Floor $floor): int => (int) $floor->floor_number
        ));
        $floorsById = $floors->keyBy(static fn (Floor $floor): int => (int) $floor->id);
        $floorsByEntrance = $floors->groupBy(
            static fn (Floor $floor): string => EntranceConfig::keyFor(self::entranceNumber($floor))
        );

        $layers = [];
        foreach ($savedLayers as $savedEntranceKey => $savedLayer) {
            if (!is_array($savedLayer)) {
                throw new CalculationException('The saved house layer is invalid.');
            }

            $entranceKey = is_string($savedEntranceKey)
                ? $savedEntranceKey
                : (string) ($savedLayer['entranceKey'] ?? '');
            $sourceFloorId = (int) ($savedLayer['sourceFloorId'] ?? 0);
            /** @var Floor|null $sourceFloor */
            $sourceFloor = $floorsById->get($sourceFloorId);
            if ($entranceKey === '' || !$sourceFloor
                || EntranceConfig::keyFor(self::entranceNumber($sourceFloor)) !== $entranceKey) {
                throw new CalculationException('The saved house layer has no matching source floor.');
            }

            $sourceGeometry = $this->geometry($sourceFloor, $geometryForFloor);
            $savedHash = (string) ($savedLayer['geometryHash'] ?? '');
            if ($savedHash !== ''
                && !hash_equals($savedHash, (string) ($sourceGeometry['geometryHash'] ?? ''))) {
                throw new CalculationException('The saved house layer geometry is stale.');
            }

            /** @var Collection<int, Floor> $entranceFloors */
            $entranceFloors = $floorsByEntrance->get($entranceKey, collect());
            $topFloorNumber = max(1, (int) $entranceFloors->max(
                static fn (Floor $floor): int => (int) $floor->floor_number
            ));
            $levelFloors = $entranceFloors->filter(
                static fn (Floor $floor): bool => (int) $floor->floor_number === $selectedFloorNumber
            )->values();
            if ($levelFloors->count() > 1) {
                throw new CalculationException('The entrance has duplicate floors on one physical level.');
            }

            /** @var Floor|null $levelFloor */
            $levelFloor = $levelFloors->first();
            $activeAtLevel = $levelFloor !== null;
            $levelPolygons = [];
            $levelAlignment = null;
            if ($levelFloor) {
                $levelGeometry = $this->geometry($levelFloor, $geometryForFloor);
                $levelAlignment = $this->levelAlignment(
                    $entranceFloors,
                    $sourceFloor,
                    $levelFloor,
                    $sourceGeometry,
                    $levelGeometry,
                    $geometryForFloor
                );
                foreach ($this->polygons($levelGeometry) as $polygon) {
                    $levelPolygons[] = $this->transformPoints($polygon, $levelAlignment);
                }
            }

            $layers[] = [
                'entranceKey' => $entranceKey,
                'sourceFloorId' => $sourceFloorId,
                'sourceGeometryHash' => (string) ($sourceGeometry['geometryHash'] ?? ''),
                'levelFloorId' => $levelFloor ? (int) $levelFloor->id : null,
                'levelFloorNumber' => $levelFloor ? $selectedFloorNumber : null,
                'activeAtLevel' => $activeAtLevel,
                'topFloorNumber' => $topFloorNumber,
                'x' => (float) ($savedLayer['x'] ?? 0),
                'y' => (float) ($savedLayer['y'] ?? 0),
                'rotation' => (float) ($savedLayer['rotation'] ?? 0),
                'scale' => (float) ($savedLayer['scale'] ?? 1),
                'flipX' => (bool) ($savedLayer['flipX'] ?? false),
                'flipY' => (bool) ($savedLayer['flipY'] ?? false),
                'viewBox' => $this->viewBox($sourceGeometry['viewBox'] ?? null),
                'polygons' => $this->polygons($sourceGeometry),
                'levelPolygons' => $levelPolygons,
                'levelAlignment' => $levelAlignment,
                'bodyPolygons' => $this->bodyPolygons($entranceFloors, $sourceFloor, $sourceGeometry, $geometryForFloor),
            ];
        }

        return [
            'floorNumber' => $selectedFloorNumber,
            'topFloorNumber' => $globalTopFloorNumber,
            'layers' => $layers,
        ];
    }

    public function rebasePoints(array $points, array $fromViewBox, array $toViewBox): array
    {
        $from = $this->viewBox($fromViewBox);
        $to = $this->viewBox($toViewBox);
        $fromRatio = $from['width'] / $from['height'];
        $toRatio = $to['width'] / $to['height'];
        if (abs($fromRatio - $toRatio) > max(0.000001, abs($toRatio) * 0.000001)) {
            throw new CalculationException('Floor coordinate systems have incompatible aspect ratios.');
        }

        $scale = $to['width'] / $from['width'];
        return array_map(function (mixed $point) use ($from, $to, $scale): array {
            if (!is_array($point) || !is_numeric($point['x'] ?? null) || !is_numeric($point['y'] ?? null)) {
                throw new CalculationException('A floor polygon contains an invalid point.');
            }

            return [
                'x' => $to['minX'] + (((float) $point['x'] - $from['minX']) * $scale),
                'y' => $to['minY'] + (((float) $point['y'] - $from['minY']) * $scale),
            ];
        }, array_values($points));
    }

    public function rebaseDirection(array $direction, array $fromViewBox, array $toViewBox): array
    {
        $midpoint = $direction['midpoint'] ?? null;
        $normal = $direction['normal'] ?? null;
        if (!is_array($midpoint) || !is_array($normal)
            || !is_numeric($midpoint['x'] ?? null) || !is_numeric($midpoint['y'] ?? null)
            || !is_numeric($normal['x'] ?? null) || !is_numeric($normal['y'] ?? null)) {
            throw new CalculationException('A window direction is incomplete.');
        }

        [$rebasedMidpoint, $rebasedEndpoint] = $this->rebasePoints([
            $midpoint,
            [
                'x' => (float) $midpoint['x'] + (float) $normal['x'],
                'y' => (float) $midpoint['y'] + (float) $normal['y'],
            ],
        ], $fromViewBox, $toViewBox);
        $normalX = $rebasedEndpoint['x'] - $rebasedMidpoint['x'];
        $normalY = $rebasedEndpoint['y'] - $rebasedMidpoint['y'];
        $length = hypot($normalX, $normalY);
        if ($length <= 0.000000001) {
            throw new CalculationException('A window direction has a zero normal.');
        }

        return [
            'midpoint' => $rebasedMidpoint,
            'normal' => ['x' => $normalX / $length, 'y' => $normalY / $length],
        ];
    }

    /**
     * @param array{scale: float, x: float, y: float} $transform point * scale + (x, y)
     */
    public function transformPoints(array $points, array $transform): array
    {
        $scale = (float) ($transform['scale'] ?? 1);
        $shiftX = (float) ($transform['x'] ?? 0);
        $shiftY = (float) ($transform['y'] ?? 0);

        return array_map(static function (mixed $point) use ($scale, $shiftX, $shiftY): array {
            if (!is_array($point) || !is_numeric($point['x'] ?? null) || !is_numeric($point['y'] ?? null)) {
                throw new CalculationException('A floor polygon contains an invalid point.');
            }

            return [
                'x' => (float) $point['x'] * $scale + $shiftX,
                'y' => (float) $point['y'] * $scale + $shiftY,
            ];
        }, array_values($points));
    }

    public function transformDirection(array $direction, array $transform): array
    {
        $midpoint = $direction['midpoint'] ?? null;
        $normal = $direction['normal'] ?? null;
        if (!is_array($midpoint) || !is_array($normal)
            || !is_numeric($midpoint['x'] ?? null) || !is_numeric($midpoint['y'] ?? null)
            || !is_numeric($normal['x'] ?? null) || !is_numeric($normal['y'] ?? null)) {
            throw new CalculationException('A window direction is incomplete.');
        }

        $length = hypot((float) $normal['x'], (float) $normal['y']);
        if ($length <= 0.000000001) {
            throw new CalculationException('A window direction has a zero normal.');
        }

        return [
            'midpoint' => $this->transformPoints([$midpoint], $transform)[0],
            'normal' => ['x' => (float) $normal['x'] / $length, 'y' => (float) $normal['y'] / $length],
        ];
    }

    /**
     * The floor plans of one entrance are not all drawn alike on the site: at 7.14 the 7th floor of entrance 1 is
     * drawn about a fifth smaller and the 5th-6th floors of entrance 2 are 60 px to the side. Every floor is fitted
     * onto the entrance's typical floor (the middle one of the floors sharing the most common set of apartment
     * areas): one scale and a shift, fitted on the apartments whose area occurs once on each of the two floors.
     * A floor without two such apartments is carried by the SVG frames, as before.
     *
     * @param int[]|null $floorIds the floors to fit, all when null
     * @return array<int, array{scale: float, x: float, y: float, fitted: bool, typical: bool}> floor id => point on
     *     the typical floor = point * scale + (x, y); `typical` marks the typical floor itself; floors with unusable
     *     geometry or an incompatible frame are left out
     */
    public static function typicalFloorTransforms(
        iterable $entranceFloors,
        callable $geometryForFloor,
        ?array $floorIds = null
    ): array {
        $items = self::areaItems($entranceFloors, $geometryForFloor);
        $typicalItem = self::typicalItem($items);
        $typical = $typicalItem === null ? null : self::usableGeometry($typicalItem['floor'], $geometryForFloor);
        if ($typical === null) {
            return [];
        }

        $transforms = [];
        foreach ($items as $item) {
            if ($floorIds !== null && !in_array($item['id'], $floorIds, true)) {
                continue;
            }
            $geometry = self::usableGeometry($item['floor'], $geometryForFloor);
            $transform = $geometry === null ? null : self::fitOnto($geometry, $typical);
            if ($transform !== null) {
                $transforms[$item['id']] = $transform + ['typical' => $item['id'] === $typicalItem['id']];
            }
        }

        return $transforms;
    }

    /** The entrance's typical floor (see typicalFloorTransforms), null when it has none with usable geometry. */
    public static function typicalFloorId(iterable $entranceFloors, callable $geometryForFloor): ?int
    {
        $item = self::typicalItem(self::areaItems($entranceFloors, $geometryForFloor));

        return $item !== null && self::usableGeometry($item['floor'], $geometryForFloor) !== null ? $item['id'] : null;
    }

    private static function areaItems(iterable $entranceFloors, callable $geometryForFloor): array
    {
        $items = [];
        foreach ($entranceFloors as $floor) {
            $areas = self::areas($floor, $geometryForFloor);
            if ($areas === null) {
                continue;
            }
            $areas = array_map(static fn (float $area): float => round($area), $areas);
            sort($areas);
            $items[] = ['floor' => $floor, 'id' => (int) $floor->id, 'number' => (int) $floor->floor_number, 'areas' => json_encode($areas)];
        }

        return $items;
    }

    /** the middle floor of the floors sharing the most common set of apartment areas */
    private static function typicalItem(array $items): ?array
    {
        if ($items === []) {
            return null;
        }
        $groups = [];
        foreach ($items as $item) {
            $groups[$item['areas']][] = $item;
        }
        usort($groups, static fn (array $left, array $right): int =>
            [count($right), min(array_column($left, 'number'))] <=> [count($left), min(array_column($right, 'number'))]);
        $typicalGroup = $groups[0];
        usort($typicalGroup, static fn (array $left, array $right): int =>
            [$left['number'], $left['id']] <=> [$right['number'], $right['id']]);

        return $typicalGroup[intdiv(count($typicalGroup) - 1, 2)];
    }

    /** @return float[]|null the floor's apartment areas, m²: from the loaded apartments, else from its geometry */
    private static function areas(mixed $floor, callable $geometryForFloor): ?array
    {
        if ($floor instanceof Floor && $floor->relationLoaded('apartmentsAll')) {
            return $floor->getRelation('apartmentsAll')->map(
                static fn ($apartment): float => is_numeric($apartment->square_value) ? (float) $apartment->square_value : 0.0
            )->values()->all();
        }
        $geometry = self::usableGeometry($floor, $geometryForFloor);

        return $geometry === null ? null : array_map(
            static fn (array $apartment): float => (float) ($apartment['area'] ?? 0),
            $geometry['apartments']
        );
    }

    private static function usableGeometry(mixed $floor, callable $geometryForFloor): ?array
    {
        try {
            $geometry = $geometryForFloor($floor);
        } catch (Throwable) {
            return null;
        }

        return is_array($geometry)
            && ($geometry['diagnostics'] ?? []) === []
            && ($geometry['apartments'] ?? []) !== []
            && self::frame($geometry['viewBox'] ?? null) !== null ? $geometry : null;
    }

    /**
     * The entrance's own outline for the picture: the apartments of its typical floor in the drawing of its source
     * floor. First floors carry terraces and are drawn shifted, so an apartment is cut along this outline, not along
     * its own floor. Without a typical floor the source floor stands in.
     */
    private function bodyPolygons(
        Collection $entranceFloors,
        Floor $sourceFloor,
        array $sourceGeometry,
        callable $geometryForFloor
    ): array {
        $typicalId = self::typicalFloorId($entranceFloors, $geometryForFloor);
        /** @var Floor|null $typicalFloor */
        $typicalFloor = $typicalId === null ? null : $entranceFloors->first(
            static fn (Floor $floor): bool => (int) $floor->id === $typicalId
        );
        if ($typicalFloor === null) {
            return $this->polygons($sourceGeometry);
        }
        try {
            $typicalGeometry = $this->geometry($typicalFloor, $geometryForFloor);
            $alignment = $this->levelAlignment(
                $entranceFloors,
                $sourceFloor,
                $typicalFloor,
                $sourceGeometry,
                $typicalGeometry,
                $geometryForFloor
            );
        } catch (CalculationException) {
            return $this->polygons($sourceGeometry);
        }

        return array_map(
            fn (array $polygon): array => $this->transformPoints($polygon, $alignment),
            $this->polygons($typicalGeometry)
        );
    }

    private function levelAlignment(
        Collection $entranceFloors,
        Floor $sourceFloor,
        Floor $levelFloor,
        array $sourceGeometry,
        array $levelGeometry,
        callable $geometryForFloor
    ): array {
        $typical = self::typicalFloorTransforms(
            $entranceFloors,
            $geometryForFloor,
            [(int) $sourceFloor->id, (int) $levelFloor->id]
        );
        $source = $typical[(int) $sourceFloor->id] ?? null;
        $level = $typical[(int) $levelFloor->id] ?? null;
        if ($source !== null && $level !== null) {
            return [
                'scale' => $level['scale'] / $source['scale'],
                'x' => ($level['x'] - $source['x']) / $source['scale'],
                'y' => ($level['y'] - $source['y']) / $source['scale'],
            ];
        }

        $frame = self::frameTransform($levelGeometry['viewBox'] ?? null, $sourceGeometry['viewBox'] ?? null);
        if ($frame === null) {
            throw new CalculationException('Floor coordinate systems have incompatible aspect ratios.');
        }

        return $frame;
    }

    private static function fitOnto(array $geometry, array $typical): ?array
    {
        $pairs = [];
        foreach ($geometry['apartments'] as $apartment) {
            $area = (float) ($apartment['area'] ?? 0);
            if ($area <= 0 || !is_array($apartment['bbox'] ?? null)) {
                continue;
            }
            $sameArea = static fn (array $item): bool => abs((float) ($item['area'] ?? 0) - $area) <= self::SAME_AREA;
            $twins = array_filter($geometry['apartments'], $sameArea);
            $matches = array_values(array_filter($typical['apartments'], $sameArea));
            if (count($twins) !== 1 || count($matches) !== 1 || !is_array($matches[0]['bbox'] ?? null)) {
                continue;
            }

            $from = $apartment['bbox'];
            $to = $matches[0]['bbox'];
            $pairs[] = [(float) $from['minX'], (float) $from['minY'], (float) $to['minX'], (float) $to['minY']];
            $pairs[] = [(float) $from['maxX'], (float) $from['maxY'], (float) $to['maxX'], (float) $to['maxY']];
        }

        if (count($pairs) >= 4) {
            $count = count($pairs);
            $fromX = array_sum(array_column($pairs, 0)) / $count;
            $fromY = array_sum(array_column($pairs, 1)) / $count;
            $toX = array_sum(array_column($pairs, 2)) / $count;
            $toY = array_sum(array_column($pairs, 3)) / $count;
            $product = 0.0;
            $spread = 0.0;
            foreach ($pairs as [$x, $y, $u, $v]) {
                $product += ($x - $fromX) * ($u - $toX) + ($y - $fromY) * ($v - $toY);
                $spread += ($x - $fromX) ** 2 + ($y - $fromY) ** 2;
            }
            if ($spread > 0) {
                $scale = $product / $spread;
                $shiftX = $toX - $scale * $fromX;
                $shiftY = $toY - $scale * $fromY;
                $error = 0.0;
                foreach ($pairs as [$x, $y, $u, $v]) {
                    $error += ($x * $scale + $shiftX - $u) ** 2 + ($y * $scale + $shiftY - $v) ** 2;
                }
                $size = hypot(
                    max(array_column($pairs, 2)) - min(array_column($pairs, 2)),
                    max(array_column($pairs, 3)) - min(array_column($pairs, 3))
                );
                if ($scale >= 0.5 && $scale <= 2 && sqrt($error / $count) <= $size * 0.02) {
                    return ['scale' => $scale, 'x' => $shiftX, 'y' => $shiftY, 'fitted' => true];
                }
            }
        }

        $frame = self::frameTransform($geometry['viewBox'] ?? null, $typical['viewBox'] ?? null);

        return $frame === null ? null : $frame + ['fitted' => false];
    }

    /** The old rebase by the SVG frames as a transform; null when the frames have different shapes. */
    private static function frameTransform(mixed $fromViewBox, mixed $toViewBox): ?array
    {
        $from = self::frame($fromViewBox);
        $to = self::frame($toViewBox);
        if ($from === null || $to === null) {
            return null;
        }
        $fromRatio = $from['width'] / $from['height'];
        $toRatio = $to['width'] / $to['height'];
        if (abs($fromRatio - $toRatio) > max(0.000001, abs($toRatio) * 0.000001)) {
            return null;
        }

        $scale = $to['width'] / $from['width'];

        return [
            'scale' => $scale,
            'x' => $to['minX'] - $from['minX'] * $scale,
            'y' => $to['minY'] - $from['minY'] * $scale,
        ];
    }

    private static function frame(mixed $viewBox): ?array
    {
        if (!is_array($viewBox)
            || !is_numeric($viewBox['minX'] ?? null)
            || !is_numeric($viewBox['minY'] ?? null)
            || !is_numeric($viewBox['width'] ?? null)
            || !is_numeric($viewBox['height'] ?? null)
            || (float) $viewBox['width'] <= 0
            || (float) $viewBox['height'] <= 0) {
            return null;
        }

        return [
            'minX' => (float) $viewBox['minX'],
            'minY' => (float) $viewBox['minY'],
            'width' => (float) $viewBox['width'],
            'height' => (float) $viewBox['height'],
        ];
    }

    private function geometry(Floor $floor, callable $geometryForFloor): array
    {
        $geometry = $geometryForFloor($floor);
        if (!is_array($geometry)
            || ($geometry['diagnostics'] ?? []) !== []
            || $this->polygons($geometry) === []) {
            throw new CalculationException('A floor has no valid public geometry.');
        }
        $this->viewBox($geometry['viewBox'] ?? null);

        return $geometry;
    }

    private function polygons(array $geometry): array
    {
        $polygons = [];
        foreach (($geometry['apartments'] ?? []) as $apartment) {
            foreach (($apartment['polygons'] ?? []) as $polygon) {
                $points = $polygon['points'] ?? null;
                if (!is_array($points) || count($points) < 3) {
                    throw new CalculationException('A floor contains an invalid apartment polygon.');
                }
                $polygons[] = $this->rebasePoints(
                    $points,
                    $geometry['viewBox'] ?? [],
                    $geometry['viewBox'] ?? []
                );
            }
        }

        return $polygons;
    }

    private function viewBox(mixed $viewBox): array
    {
        $frame = self::frame($viewBox);
        if ($frame === null) {
            throw new CalculationException('A floor coordinate system is invalid.');
        }

        return $frame;
    }

    private static function entranceNumber(Floor $floor): ?int
    {
        return $floor->entrance_number === null || $floor->entrance_number === ''
            ? null
            : (int) $floor->entrance_number;
    }
}
