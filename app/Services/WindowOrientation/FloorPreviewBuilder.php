<?php

namespace App\Services\WindowOrientation;

class FloorPreviewBuilder
{
    public function build(array $geometry, array $marks, array $results): array
    {
        $apartments = array_map(static function (array $apartment): array {
            return [
                'apartmentId' => (int) $apartment['apartmentId'],
                'label' => (string) ($apartment['label'] ?? ''),
                'bbox' => $apartment['bbox'],
                'polygons' => array_map(
                    static fn (array $polygon): array => $polygon['points'] ?? [],
                    $apartment['polygons'] ?? []
                ),
            ];
        }, $geometry['apartments'] ?? []);

        $markedWalls = array_map(static fn (array $mark): array => [
            'apartmentId' => (int) $mark['apartment_id'],
            'x1' => (float) $mark['x1'],
            'y1' => (float) $mark['y1'],
            'x2' => (float) $mark['x2'],
            'y2' => (float) $mark['y2'],
        ], $marks);

        $directions = [];
        foreach ($results as $result) {
            foreach (($result['results_json'] ?? []) as $item) {
                if (!isset($item['midpoint']['x'], $item['midpoint']['y'], $item['direction_8'])) {
                    continue;
                }
                $directions[] = [
                    'apartmentId' => (int) $result['apartment_id'],
                    'direction' => (string) $item['direction_8'],
                    'azimuth' => isset($item['azimuth']) ? (float) $item['azimuth'] : null,
                    'midpoint' => [
                        'x' => (float) $item['midpoint']['x'],
                        'y' => (float) $item['midpoint']['y'],
                    ],
                    'normal' => isset($item['normal']['x'], $item['normal']['y']) ? [
                        'x' => (float) $item['normal']['x'],
                        'y' => (float) $item['normal']['y'],
                    ] : null,
                ];
            }
        }

        return [
            'viewBox' => $geometry['viewBox'],
            'backgroundUrl' => $geometry['backgroundUrl'] ?? null,
            'apartments' => $apartments,
            'markedWalls' => $markedWalls,
            'directions' => $directions,
        ];
    }
}
