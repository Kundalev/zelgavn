<?php

namespace App\Services\WindowOrientation;

class SvgPathParser
{
    private const SUPPORTED_COMMANDS = ['M', 'L', 'H', 'V', 'C', 'Z'];
    private const MAX_CURVE_DEPTH = 12;

    /**
     * @return array{polygons: array<int, array{points: array, segments: array, closed: bool}>, warnings: array<int, string>}
     */
    public function parse(string $svgContent, float $tolerance): array
    {
        if (!is_finite($tolerance) || $tolerance <= 0) {
            throw new SvgParseException('Допуск разбора SVG должен быть положительным конечным числом.');
        }

        $paths = $this->extractPaths($svgContent);
        $polygons = [];
        $warnings = [];

        foreach ($paths as $pathIndex => $pathData) {
            foreach ($this->parsePath($pathData, $tolerance, $pathIndex, $warnings) as $polygon) {
                $polygons[] = $polygon;
            }
        }

        if ($polygons === []) {
            throw new SvgParseException('В SVG не найдено ни одного замкнутого контура.');
        }

        return ['polygons' => $polygons, 'warnings' => $warnings];
    }

    /** @return array<int, string> */
    private function extractPaths(string $svgContent): array
    {
        $svgContent = trim($svgContent);
        if ($svgContent === '') {
            throw new SvgParseException('SVG-контур пуст.');
        }

        preg_match_all('/\bd\s*=\s*(["\'])(.*?)\1/is', $svgContent, $matches);
        if (!empty($matches[2])) {
            return array_map(
                static fn (string $value): string => html_entity_decode($value, ENT_QUOTES | ENT_HTML5),
                $matches[2]
            );
        }

        if (str_contains($svgContent, '<')) {
            throw new SvgParseException('В SVG не найден атрибут path d.');
        }

        return [$svgContent];
    }

    /**
     * @param array<int, string> $warnings
     * @return array<int, array{points: array, segments: array, closed: bool}>
     */
    private function parsePath(string $pathData, float $tolerance, int $pathIndex, array &$warnings): array
    {
        $tokens = $this->tokenize($pathData);
        $polygons = [];
        $points = [];
        $current = null;
        $start = null;
        $command = null;
        $index = 0;

        while ($index < count($tokens)) {
            if ($this->isCommand($tokens[$index])) {
                $command = $tokens[$index++];
                $upper = strtoupper($command);
                if (!in_array($upper, self::SUPPORTED_COMMANDS, true)) {
                    throw new SvgParseException("Неподдерживаемая SVG-команда {$command} в контуре " . ($pathIndex + 1) . '.');
                }
            } elseif ($command === null) {
                throw new SvgParseException('SVG-контур должен начинаться с команды M/m.');
            }

            $upper = strtoupper($command);
            $relative = ctype_lower($command);

            if ($upper === 'Z') {
                if ($points === [] || $start === null || $current === null) {
                    throw new SvgParseException('Команда Z/z встретилась до начала контура.');
                }
                if ($this->distance($points[array_key_last($points)], $start) <= $tolerance && count($points) > 1) {
                    array_pop($points);
                }
                if (count($points) < 3) {
                    throw new SvgParseException('Замкнутый SVG-контур содержит меньше трёх значимых точек.');
                }
                $polygons[] = $this->buildPolygon($points, $tolerance);
                $points = [];
                $current = $start;
                $start = null;
                $command = null;
                continue;
            }

            if ($upper === 'M') {
                [$x, $y] = $this->numbers($tokens, $index, 2, $command);
                if ($points !== []) {
                    throw new SvgParseException('Незамкнутый под-контур перед новой командой M/m.');
                }
                $base = $relative && $current !== null ? $current : ['x' => 0.0, 'y' => 0.0];
                $current = $this->point($relative ? $base['x'] + $x : $x, $relative ? $base['y'] + $y : $y);
                $start = $current;
                $points[] = $current;
                $command = $relative ? 'l' : 'L';
                continue;
            }

            if ($current === null || $points === []) {
                throw new SvgParseException("Команда {$command} встретилась до M/m.");
            }

            if ($upper === 'L') {
                [$x, $y] = $this->numbers($tokens, $index, 2, $command);
                $next = $this->point($relative ? $current['x'] + $x : $x, $relative ? $current['y'] + $y : $y);
                $this->appendPoint($points, $next, $tolerance);
                $current = $next;
                continue;
            }

            if ($upper === 'H') {
                [$x] = $this->numbers($tokens, $index, 1, $command);
                $next = $this->point($relative ? $current['x'] + $x : $x, $current['y']);
                $this->appendPoint($points, $next, $tolerance);
                $current = $next;
                continue;
            }

            if ($upper === 'V') {
                [$y] = $this->numbers($tokens, $index, 1, $command);
                $next = $this->point($current['x'], $relative ? $current['y'] + $y : $y);
                $this->appendPoint($points, $next, $tolerance);
                $current = $next;
                continue;
            }

            if ($upper === 'C') {
                [$x1, $y1, $x2, $y2, $x, $y] = $this->numbers($tokens, $index, 6, $command);
                $control1 = $this->point($relative ? $current['x'] + $x1 : $x1, $relative ? $current['y'] + $y1 : $y1);
                $control2 = $this->point($relative ? $current['x'] + $x2 : $x2, $relative ? $current['y'] + $y2 : $y2);
                $next = $this->point($relative ? $current['x'] + $x : $x, $relative ? $current['y'] + $y : $y);
                $flattened = [];
                $hitDepthLimit = false;
                $this->flattenCubic($current, $control1, $control2, $next, $tolerance, 0, $flattened, $hitDepthLimit);
                foreach ($flattened as $flattenedPoint) {
                    $this->appendPoint($points, $flattenedPoint, $tolerance);
                }
                if ($hitDepthLimit) {
                    $warnings[] = 'Кривая в контуре ' . ($pathIndex + 1) . ' достигла предела детализации.';
                }
                $current = $next;
            }
        }

        if ($points !== []) {
            throw new SvgParseException('SVG-контур не замкнут командой Z/z.');
        }

        return $polygons;
    }

    /** @return array<int, string> */
    private function tokenize(string $pathData): array
    {
        preg_match_all(
            '/[-+]?(?:\d*\.\d+|\d+\.?)(?:[eE][-+]?\d+)?|[A-Za-z]/',
            $pathData,
            $matches,
            PREG_OFFSET_CAPTURE
        );

        $tokens = [];
        $offset = 0;
        foreach ($matches[0] as [$token, $position]) {
            $gap = substr($pathData, $offset, $position - $offset);
            if (preg_match('/[^\s,]/', $gap)) {
                throw new SvgParseException('Некорректный фрагмент SVG-пути: ' . trim($gap));
            }
            $tokens[] = $token;
            $offset = $position + strlen($token);
        }

        if (preg_match('/[^\s,]/', substr($pathData, $offset))) {
            throw new SvgParseException('Некорректный конец SVG-пути.');
        }
        if ($tokens === []) {
            throw new SvgParseException('SVG-путь пуст.');
        }

        return $tokens;
    }

    /** @return array<int, float> */
    private function numbers(array $tokens, int &$index, int $count, string $command): array
    {
        $values = [];
        for ($position = 0; $position < $count; $position++) {
            if (!isset($tokens[$index]) || $this->isCommand($tokens[$index])) {
                throw new SvgParseException("Недостаточно координат для команды {$command}.");
            }
            $value = (float) $tokens[$index++];
            if (!is_finite($value)) {
                throw new SvgParseException("Неконечная координата в команде {$command}.");
            }
            $values[] = $this->normalizeZero($value);
        }

        return $values;
    }

    private function isCommand(string $token): bool
    {
        return strlen($token) === 1 && ctype_alpha($token);
    }

    /** @return array{x: float, y: float} */
    private function point(float $x, float $y): array
    {
        if (!is_finite($x) || !is_finite($y)) {
            throw new SvgParseException('SVG содержит неконечную координату.');
        }

        return ['x' => $this->normalizeZero($x), 'y' => $this->normalizeZero($y)];
    }

    private function appendPoint(array &$points, array $point, float $tolerance): void
    {
        if ($this->distance($points[array_key_last($points)], $point) > $tolerance) {
            $points[] = $point;
        }
    }

    /** @return array{points: array, segments: array, closed: bool} */
    private function buildPolygon(array $points, float $tolerance): array
    {
        $segments = [];
        $count = count($points);
        for ($index = 0; $index < $count; $index++) {
            $from = $points[$index];
            $to = $points[($index + 1) % $count];
            $length = $this->distance($from, $to);
            if ($length <= $tolerance) {
                continue;
            }
            $segments[] = [
                'x1' => $from['x'],
                'y1' => $from['y'],
                'x2' => $to['x'],
                'y2' => $to['y'],
                'length' => $length,
                'segment_key' => $this->segmentKey($from, $to),
            ];
        }

        if (count($segments) < 3) {
            throw new SvgParseException('После удаления микросегментов контур содержит меньше трёх сторон.');
        }

        return ['points' => array_values($points), 'segments' => $segments, 'closed' => true];
    }

    private function flattenCubic(
        array $p0,
        array $p1,
        array $p2,
        array $p3,
        float $tolerance,
        int $depth,
        array &$output,
        bool &$hitDepthLimit
    ): void {
        $flatEnough = max(
            $this->distanceToLine($p1, $p0, $p3),
            $this->distanceToLine($p2, $p0, $p3)
        ) <= $tolerance;

        if ($flatEnough || $depth >= self::MAX_CURVE_DEPTH) {
            if (!$flatEnough) {
                $hitDepthLimit = true;
            }
            $output[] = $p3;
            return;
        }

        $p01 = $this->midpoint($p0, $p1);
        $p12 = $this->midpoint($p1, $p2);
        $p23 = $this->midpoint($p2, $p3);
        $p012 = $this->midpoint($p01, $p12);
        $p123 = $this->midpoint($p12, $p23);
        $p0123 = $this->midpoint($p012, $p123);

        $this->flattenCubic($p0, $p01, $p012, $p0123, $tolerance, $depth + 1, $output, $hitDepthLimit);
        $this->flattenCubic($p0123, $p123, $p23, $p3, $tolerance, $depth + 1, $output, $hitDepthLimit);
    }

    private function distanceToLine(array $point, array $lineStart, array $lineEnd): float
    {
        $dx = $lineEnd['x'] - $lineStart['x'];
        $dy = $lineEnd['y'] - $lineStart['y'];
        $length = hypot($dx, $dy);
        if ($length === 0.0) {
            return $this->distance($point, $lineStart);
        }

        return abs($dy * $point['x'] - $dx * $point['y'] + $lineEnd['x'] * $lineStart['y'] - $lineEnd['y'] * $lineStart['x']) / $length;
    }

    /** @return array{x: float, y: float} */
    private function midpoint(array $a, array $b): array
    {
        return $this->point(($a['x'] + $b['x']) / 2, ($a['y'] + $b['y']) / 2);
    }

    private function distance(array $a, array $b): float
    {
        return hypot($b['x'] - $a['x'], $b['y'] - $a['y']);
    }

    private function segmentKey(array $a, array $b): string
    {
        if ($a['x'] > $b['x'] || ($a['x'] === $b['x'] && $a['y'] > $b['y'])) {
            [$a, $b] = [$b, $a];
        }
        $canonical = implode(',', [
            $this->formatCoordinate($a['x']),
            $this->formatCoordinate($a['y']),
            $this->formatCoordinate($b['x']),
            $this->formatCoordinate($b['y']),
        ]);

        return hash('sha256', $canonical);
    }

    private function formatCoordinate(float $value): string
    {
        return number_format($this->normalizeZero($value), 6, '.', '');
    }

    private function normalizeZero(float $value): float
    {
        return abs($value) < 1.0E-12 ? 0.0 : $value;
    }
}
