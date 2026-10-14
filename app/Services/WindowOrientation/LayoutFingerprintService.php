<?php

namespace App\Services\WindowOrientation;

class LayoutFingerprintService
{
    public function layoutFingerprint(array $viewBox, array $apartments): string
    {
        $shapeKeys = array_map(fn (array $apartment): string => $this->apartmentShapeKey($apartment), $apartments);
        sort($shapeKeys, SORT_STRING);

        return hash('sha256', json_encode([
            'viewBox' => $this->canonicalViewBox($viewBox),
            'apartments' => $shapeKeys,
        ], JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION));
    }

    public function apartmentShapeKey(array $apartment): string
    {
        $polygons = array_map(fn (array $polygon): string => $this->canonicalRing($polygon['points']), $apartment['polygons']);
        sort($polygons, SORT_STRING);

        return hash('sha256', implode('|', $polygons));
    }

    private function canonicalViewBox(array $viewBox): array
    {
        return [
            $this->number((float) $viewBox['minX']),
            $this->number((float) $viewBox['minY']),
            $this->number((float) $viewBox['width']),
            $this->number((float) $viewBox['height']),
        ];
    }

    private function canonicalRing(array $points): string
    {
        $tokens = array_map(
            fn (array $point): string => $this->number((float) $point['x']) . ',' . $this->number((float) $point['y']),
            $points
        );
        $variants = [];
        foreach ([$tokens, array_reverse($tokens)] as $direction) {
            $count = count($direction);
            for ($offset = 0; $offset < $count; $offset++) {
                $variants[] = implode(';', array_merge(array_slice($direction, $offset), array_slice($direction, 0, $offset)));
            }
        }
        sort($variants, SORT_STRING);

        return $variants[0] ?? '';
    }

    private function number(float $value): string
    {
        if (abs($value) < 1.0E-12) {
            $value = 0.0;
        }

        return number_format($value, 6, '.', '');
    }
}
