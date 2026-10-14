<?php

namespace App\Services\WindowOrientation;

use App\Models\Apartment;
use App\Models\Floor;

class GeometryHashService
{
    public function apartmentHash(Apartment $apartment): string
    {
        return hash('sha256', $this->normalizeText((string) $apartment->svg_content));
    }

    public function floorHash(Floor $floor, array $apartmentGeometries, array $viewBox): string
    {
        usort(
            $apartmentGeometries,
            static fn (array $a, array $b): int => ((int) ($a['apartmentId'] ?? 0)) <=> ((int) ($b['apartmentId'] ?? 0))
        );

        $payload = [
            'floorId' => (int) $floor->id,
            'entranceNumber' => $floor->entrance_number === null ? null : (int) $floor->entrance_number,
            'floorNumber' => $floor->floor_number === null ? null : (int) $floor->floor_number,
            'floorSvg' => $this->normalizeText((string) ($floor->svg_content ?? '')),
            'viewBox' => $viewBox,
            'apartments' => $apartmentGeometries,
        ];

        return hash('sha256', json_encode($this->canonicalize($payload), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR));
    }

    private function normalizeText(string $value): string
    {
        return trim((string) preg_replace('/\s+/', ' ', str_replace(["\r\n", "\r"], "\n", $value)));
    }

    private function canonicalize(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }

        if (!array_is_list($value)) {
            ksort($value);
        }
        foreach ($value as $key => $item) {
            $value[$key] = $this->canonicalize($item);
        }

        return $value;
    }
}
