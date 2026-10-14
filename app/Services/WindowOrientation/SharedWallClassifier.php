<?php

namespace App\Services\WindowOrientation;

use InvalidArgumentException;

class SharedWallClassifier
{
    /**
     * @param array<int, array{apartmentId:int, segments:array}> $apartmentGeometries
     * @return array<int, array<int, array>> Segments grouped by apartment ID.
     */
    public function classify(array $apartmentGeometries, float $tolerance): array
    {
        if (!is_finite($tolerance) || $tolerance <= 0) {
            throw new InvalidArgumentException('Wall comparison tolerance must be positive and finite.');
        }

        $result = [];
        foreach ($apartmentGeometries as $geometry) {
            $apartmentId = (int) $geometry['apartmentId'];
            foreach ($geometry['segments'] ?? [] as $segment) {
                $segment['shared'] = false;
                $segment['shared_with'] = [];
                $result[$apartmentId][] = $segment;
            }
            $result[$apartmentId] ??= [];
        }

        $apartmentIds = array_keys($result);
        for ($leftIndex = 0; $leftIndex < count($apartmentIds); $leftIndex++) {
            $leftId = $apartmentIds[$leftIndex];
            for ($rightIndex = $leftIndex + 1; $rightIndex < count($apartmentIds); $rightIndex++) {
                $rightId = $apartmentIds[$rightIndex];
                foreach ($result[$leftId] as $leftSegmentIndex => $leftSegment) {
                    foreach ($result[$rightId] as $rightSegmentIndex => $rightSegment) {
                        if (!$this->coincident($leftSegment, $rightSegment, $tolerance)) {
                            continue;
                        }
                        $result[$leftId][$leftSegmentIndex]['shared'] = true;
                        $result[$leftId][$leftSegmentIndex]['shared_with'][] = $rightId;
                        $result[$rightId][$rightSegmentIndex]['shared'] = true;
                        $result[$rightId][$rightSegmentIndex]['shared_with'][] = $leftId;
                    }
                }
            }
        }

        foreach ($result as &$segments) {
            foreach ($segments as &$segment) {
                $segment['shared_with'] = array_values(array_unique($segment['shared_with']));
                sort($segment['shared_with']);
            }
            unset($segment);
        }
        unset($segments);

        return $result;
    }

    private function coincident(array $a, array $b, float $tolerance): bool
    {
        return (
            $this->pointDistance($a['x1'], $a['y1'], $b['x1'], $b['y1']) <= $tolerance
            && $this->pointDistance($a['x2'], $a['y2'], $b['x2'], $b['y2']) <= $tolerance
        ) || (
            $this->pointDistance($a['x1'], $a['y1'], $b['x2'], $b['y2']) <= $tolerance
            && $this->pointDistance($a['x2'], $a['y2'], $b['x1'], $b['y1']) <= $tolerance
        );
    }

    private function pointDistance(float $x1, float $y1, float $x2, float $y2): float
    {
        return hypot($x2 - $x1, $y2 - $y1);
    }
}
