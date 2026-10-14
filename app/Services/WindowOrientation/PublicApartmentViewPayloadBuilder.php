<?php

namespace App\Services\WindowOrientation;

class PublicApartmentViewPayloadBuilder
{
    public function build(array $candidate): ?array
    {
        if (!($candidate['enabled'] ?? false)) {
            return null;
        }

        $map = $candidate['map'] ?? null;
        $placement = $candidate['placement'] ?? null;
        $house = $candidate['house'] ?? null;
        $apartment = $candidate['apartment'] ?? null;

        if (!$this->validMap($map)
            || !$this->validPlacement($placement)
            || !$this->validHouse($house, $apartment)
            || !is_array($apartment)
            || empty($apartment['polygons'])
            || empty($apartment['directions'])) {
            return null;
        }

        return compact('map', 'placement', 'house', 'apartment');
    }

    private function validHouse(mixed $house, mixed $apartment): bool
    {
        if (!is_array($house)
            || !is_array($apartment)
            || !is_numeric($house['floorNumber'] ?? null)
            || !is_numeric($house['topFloorNumber'] ?? null)
            || (int) $house['floorNumber'] < 1
            || (int) $house['topFloorNumber'] < (int) $house['floorNumber']
            || !is_array($house['layers'] ?? null)
            || $house['layers'] === []
            || !is_numeric($apartment['floorNumber'] ?? null)
            || (int) $apartment['floorNumber'] !== (int) $house['floorNumber']) {
            return false;
        }

        $selectedEntranceKey = (string) ($apartment['entranceKey'] ?? '');
        $hasSelectedLevel = false;
        foreach ($house['layers'] as $layer) {
            if (!$this->validLayer($layer, (int) $house['floorNumber'])) {
                return false;
            }
            if (($layer['activeAtLevel'] ?? false) === true
                && (string) ($layer['entranceKey'] ?? '') === $selectedEntranceKey) {
                $hasSelectedLevel = true;
            }
        }

        return $selectedEntranceKey !== '' && $hasSelectedLevel;
    }

    private function validLayer(mixed $layer, int $floorNumber): bool
    {
        if (!is_array($layer)
            || !is_string($layer['entranceKey'] ?? null)
            || $layer['entranceKey'] === ''
            || !is_numeric($layer['sourceFloorId'] ?? null)
            || (int) $layer['sourceFloorId'] < 1
            || !is_bool($layer['activeAtLevel'] ?? null)
            || !is_numeric($layer['topFloorNumber'] ?? null)
            || (int) $layer['topFloorNumber'] < 1
            || !$this->validViewBox($layer['viewBox'] ?? null)
            || !$this->validPolygons($layer['polygons'] ?? null)
            || !is_array($layer['levelPolygons'] ?? null)) {
            return false;
        }

        if ($layer['activeAtLevel']) {
            return is_numeric($layer['levelFloorId'] ?? null)
                && (int) $layer['levelFloorId'] > 0
                && is_numeric($layer['levelFloorNumber'] ?? null)
                && (int) $layer['levelFloorNumber'] === $floorNumber
                && $this->validPolygons($layer['levelPolygons']);
        }

        return array_key_exists('levelFloorId', $layer)
            && $layer['levelFloorId'] === null
            && array_key_exists('levelFloorNumber', $layer)
            && $layer['levelFloorNumber'] === null
            && $layer['levelPolygons'] === [];
    }

    private function validViewBox(mixed $viewBox): bool
    {
        return is_array($viewBox)
            && is_numeric($viewBox['minX'] ?? null)
            && is_numeric($viewBox['minY'] ?? null)
            && is_numeric($viewBox['width'] ?? null)
            && is_numeric($viewBox['height'] ?? null)
            && (float) $viewBox['width'] > 0
            && (float) $viewBox['height'] > 0;
    }

    private function validPolygons(mixed $polygons): bool
    {
        if (!is_array($polygons) || $polygons === []) {
            return false;
        }

        foreach ($polygons as $polygon) {
            if (!is_array($polygon) || count($polygon) < 3) {
                return false;
            }
            foreach ($polygon as $point) {
                if (!$this->validPoint($point)) {
                    return false;
                }
            }
        }

        return true;
    }


    private function validMap(mixed $map): bool
    {
        return is_array($map)
            && ($map['configured'] ?? false) === true
            && is_string($map['tileUrl'] ?? null)
            && $map['tileUrl'] !== ''
            && is_numeric($map['imageWidth'] ?? null)
            && is_numeric($map['imageHeight'] ?? null)
            && is_numeric($map['minZoom'] ?? null)
            && is_numeric($map['maxZoom'] ?? null);
    }

    private function validPlacement(mixed $placement): bool
    {
        if (!is_array($placement)
            || !is_numeric($placement['lat'] ?? null)
            || !is_numeric($placement['lng'] ?? null)
            || !is_numeric($placement['zoom'] ?? null)
            || !is_array($placement['corners'] ?? null)
            || count($placement['corners']) !== 4
            || !$this->validPoint($placement['heightTop'] ?? null)
            || !$this->validPoint($placement['heightBottom'] ?? null)) {
            return false;
        }

        foreach ($placement['corners'] as $corner) {
            if (!$this->validPoint($corner)) {
                return false;
            }
        }

        return true;
    }

    private function validPoint(mixed $point): bool
    {
        return is_array($point)
            && is_numeric($point['x'] ?? null)
            && is_numeric($point['y'] ?? null);
    }
}
