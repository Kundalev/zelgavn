<?php

namespace App\Services\WindowOrientation;

class OrientationCalculator
{
    /**
     * @return array{screen_angle:float, azimuth:float, direction_8:string, normal:array{x:float,y:float}, midpoint:array{x:float,y:float}}
     */
    public function calculate(array $polygon, array $segment, float $northAngleDeg, float $tolerance): array
    {
        if (!is_finite($northAngleDeg) || $northAngleDeg < 0 || $northAngleDeg >= 360) {
            throw new CalculationException('Угол севера должен быть в диапазоне от 0 до 359.999… градусов.');
        }
        if (!is_finite($tolerance) || $tolerance <= 0) {
            throw new CalculationException('Допуск расчёта должен быть положительным конечным числом.');
        }
        if (count($polygon) < 3) {
            throw new CalculationException('Полигон квартиры содержит меньше трёх точек.');
        }

        foreach (['x1', 'y1', 'x2', 'y2'] as $coordinate) {
            if (!isset($segment[$coordinate]) || !is_numeric($segment[$coordinate]) || !is_finite((float) $segment[$coordinate])) {
                throw new CalculationException('Сегмент содержит некорректные координаты.');
            }
        }

        $dx = (float) $segment['x2'] - (float) $segment['x1'];
        $dy = (float) $segment['y2'] - (float) $segment['y1'];
        $length = hypot($dx, $dy);
        if ($length <= $tolerance) {
            throw new CalculationException('Невозможно рассчитать направление для нулевого или слишком короткого сегмента.');
        }

        $midpoint = [
            'x' => ((float) $segment['x1'] + (float) $segment['x2']) / 2,
            'y' => ((float) $segment['y1'] + (float) $segment['y2']) / 2,
        ];
        $leftNormal = ['x' => -$dy / $length, 'y' => $dx / $length];
        $rightNormal = ['x' => $dy / $length, 'y' => -$dx / $length];
        $normal = $this->selectOutwardNormal($polygon, $midpoint, $leftNormal, $rightNormal, $length, $tolerance);

        $screenAngle = $this->normalize(rad2deg(atan2($normal['x'], -$normal['y'])));
        $azimuth = $this->normalize($screenAngle - $northAngleDeg);

        return [
            'screen_angle' => $screenAngle,
            'azimuth' => $azimuth,
            'direction_8' => $this->direction8($azimuth),
            'normal' => $normal,
            'midpoint' => $midpoint,
        ];
    }

    public function direction8(float $azimuth): string
    {
        if (!is_finite($azimuth)) {
            throw new CalculationException('Азимут должен быть конечным числом.');
        }

        $directions = ['N', 'NE', 'E', 'SE', 'S', 'SW', 'W', 'NW'];
        $index = ((int) floor(($this->normalize($azimuth) + 22.5) / 45.0)) % 8;

        return $directions[$index];
    }

    private function selectOutwardNormal(
        array $polygon,
        array $midpoint,
        array $leftNormal,
        array $rightNormal,
        float $segmentLength,
        float $tolerance
    ): array {
        $baseOffset = max($tolerance * 10, $segmentLength * 0.00001);
        foreach ([1.0, 3.0, 10.0] as $multiplier) {
            $offset = min($baseOffset * $multiplier, $segmentLength * 0.1);
            $leftSample = [
                'x' => $midpoint['x'] + $leftNormal['x'] * $offset,
                'y' => $midpoint['y'] + $leftNormal['y'] * $offset,
            ];
            $rightSample = [
                'x' => $midpoint['x'] + $rightNormal['x'] * $offset,
                'y' => $midpoint['y'] + $rightNormal['y'] * $offset,
            ];
            $leftInside = $this->pointInPolygon($leftSample, $polygon);
            $rightInside = $this->pointInPolygon($rightSample, $polygon);

            if ($leftInside !== $rightInside) {
                return $leftInside ? $rightNormal : $leftNormal;
            }
        }

        throw new CalculationException('Не удалось однозначно определить внешнюю нормаль сегмента.');
    }

    private function pointInPolygon(array $point, array $polygon): bool
    {
        $inside = false;
        $count = count($polygon);
        for ($i = 0, $j = $count - 1; $i < $count; $j = $i++) {
            $xi = (float) $polygon[$i]['x'];
            $yi = (float) $polygon[$i]['y'];
            $xj = (float) $polygon[$j]['x'];
            $yj = (float) $polygon[$j]['y'];
            if (!is_finite($xi) || !is_finite($yi) || !is_finite($xj) || !is_finite($yj)) {
                throw new CalculationException('Полигон содержит некорректные координаты.');
            }

            $crosses = (($yi > $point['y']) !== ($yj > $point['y']))
                && ($point['x'] < ($xj - $xi) * ($point['y'] - $yi) / ($yj - $yi) + $xi);
            if ($crosses) {
                $inside = !$inside;
            }
        }

        return $inside;
    }

    private function normalize(float $angle): float
    {
        $normalized = fmod($angle, 360.0);
        if ($normalized < 0) {
            $normalized += 360.0;
        }

        return abs($normalized) < 1.0E-12 ? 0.0 : $normalized;
    }
}
