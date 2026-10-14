<?php

namespace App\Services\WindowOrientation;

class LayoutGroupStatusService
{
    public function summarize(array $floors): array
    {
        $savedFloorCount = count(array_filter($floors, static function (array $floor): bool {
            return in_array($floor['status'] ?? 'new', ['marked', 'partial', 'calculated'], true)
                || (int) ($floor['markedWallCount'] ?? 0) > 0;
        }));
        $calculatedFloorCount = count(array_filter(
            $floors,
            static fn (array $floor): bool => ($floor['status'] ?? 'new') === 'calculated'
        ));

        if (collect($floors)->contains(fn (array $floor): bool => (bool) ($floor['stale'] ?? false))) {
            $status = 'stale';
            $statusLabel = 'Устарело';
        } elseif ($floors !== [] && $calculatedFloorCount === count($floors)) {
            $status = 'ready';
            $statusLabel = 'Готово';
        } elseif ($savedFloorCount > 0) {
            $status = 'draft';
            $statusLabel = 'Черновик';
        } else {
            $status = 'new';
            $statusLabel = 'Не размечено';
        }

        return compact('status', 'statusLabel', 'savedFloorCount', 'calculatedFloorCount');
    }
}
