<?php

namespace App\Services\WindowOrientation;

use App\Models\Floor;
use App\Models\HousType;

class FloorCoordinateSystemResolver
{
    /**
     * @return array{minX: float, minY: float, width: float, height: float, source: string}
     */
    public function resolve(HousType $house, Floor $floor, array $polygons): array
    {
        $viewBox = $this->extractViewBox((string) ($floor->svg_content ?? ''));
        if ($viewBox !== null) {
            return $viewBox + ['source' => 'floor_svg_viewbox'];
        }

        $realtyTypeId = (int) $house->getRealityTypeId();
        if ($realtyTypeId === 16) {
            return ['minX' => 0.0, 'minY' => 0.0, 'width' => 3000.0, 'height' => 2075.0, 'source' => 'realty_type_16_default'];
        }
        if ($realtyTypeId > 0) {
            return ['minX' => 0.0, 'minY' => 0.0, 'width' => 1115.0, 'height' => 900.0, 'source' => 'standard_house_default'];
        }

        return $this->paddedUnion($polygons);
    }

    /** @return array{minX: float, minY: float, width: float, height: float}|null */
    private function extractViewBox(string $svg): ?array
    {
        if (!preg_match('/\bviewBox\s*=\s*(["\'])(.*?)\1/is', $svg, $match)) {
            return null;
        }

        $values = preg_split('/[\s,]+/', trim($match[2]));
        if (count($values) !== 4) {
            return null;
        }
        $values = array_map('floatval', $values);
        if (!array_reduce($values, static fn (bool $valid, float $value): bool => $valid && is_finite($value), true)) {
            return null;
        }
        if ($values[2] <= 0 || $values[3] <= 0) {
            return null;
        }

        return ['minX' => $values[0], 'minY' => $values[1], 'width' => $values[2], 'height' => $values[3]];
    }

    /** @return array{minX: float, minY: float, width: float, height: float, source: string} */
    private function paddedUnion(array $polygons): array
    {
        $xValues = [];
        $yValues = [];
        foreach ($polygons as $polygon) {
            foreach ($polygon['points'] ?? [] as $point) {
                $x = (float) ($point['x'] ?? NAN);
                $y = (float) ($point['y'] ?? NAN);
                if (is_finite($x) && is_finite($y)) {
                    $xValues[] = $x;
                    $yValues[] = $y;
                }
            }
        }

        if ($xValues === [] || $yValues === []) {
            return ['minX' => 0.0, 'minY' => 0.0, 'width' => 1115.0, 'height' => 900.0, 'source' => 'empty_geometry_default'];
        }

        $minX = min($xValues);
        $maxX = max($xValues);
        $minY = min($yValues);
        $maxY = max($yValues);
        $spanX = max($maxX - $minX, 1.0);
        $spanY = max($maxY - $minY, 1.0);
        $padding = max($spanX, $spanY) * 0.05;

        return [
            'minX' => $minX - $padding,
            'minY' => $minY - $padding,
            'width' => $spanX + $padding * 2,
            'height' => $spanY + $padding * 2,
            'source' => 'polygon_union_padded',
        ];
    }
}
