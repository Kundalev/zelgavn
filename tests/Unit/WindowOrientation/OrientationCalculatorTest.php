<?php

namespace Tests\Unit\WindowOrientation;

use App\Services\WindowOrientation\CalculationException;
use App\Services\WindowOrientation\OrientationCalculator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class OrientationCalculatorTest extends TestCase
{
    private OrientationCalculator $calculator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calculator = new OrientationCalculator();
    }

    #[DataProvider('cardinalCases')]
    public function test_required_angle_examples(array $segment, float $north, float $azimuth, string $direction): void
    {
        $result = $this->calculator->calculate($this->square(), $segment, $north, 0.001);

        $this->assertEqualsWithDelta($azimuth, $result['azimuth'], 0.000001);
        $this->assertSame($direction, $result['direction_8']);
    }

    public static function cardinalCases(): array
    {
        return [
            'north 0, top wall' => [self::segment(0, 0, 10, 0), 0.0, 0.0, 'N'],
            'north 0, right wall' => [self::segment(10, 0, 10, 10), 0.0, 90.0, 'E'],
            'north 90, right wall' => [self::segment(10, 0, 10, 10), 90.0, 0.0, 'N'],
            'north 315, top wall' => [self::segment(0, 0, 10, 0), 315.0, 45.0, 'NE'],
        ];
    }

    #[DataProvider('directionBoundaries')]
    public function test_all_half_open_sector_boundaries(float $azimuth, string $expected): void
    {
        $this->assertSame($expected, $this->calculator->direction8($azimuth));
    }

    public static function directionBoundaries(): array
    {
        return [
            [0.0, 'N'], [22.49, 'N'], [22.50, 'NE'],
            [67.49, 'NE'], [67.50, 'E'], [112.49, 'E'], [112.50, 'SE'],
            [157.49, 'SE'], [157.50, 'S'], [202.49, 'S'], [202.50, 'SW'],
            [247.49, 'SW'], [247.50, 'W'], [292.49, 'W'], [292.50, 'NW'],
            [337.49, 'NW'], [337.50, 'N'], [359.999, 'N'], [360.0, 'N'], [-0.01, 'N'],
        ];
    }

    public function test_outward_normal_is_independent_of_winding_and_segment_direction(): void
    {
        $clockwise = $this->calculator->calculate($this->square(), self::segment(0, 0, 10, 0), 0, 0.001);
        $counterClockwise = $this->calculator->calculate(array_reverse($this->square()), self::segment(10, 0, 0, 0), 0, 0.001);

        $this->assertEqualsWithDelta(0.0, $clockwise['azimuth'], 0.000001);
        $this->assertEqualsWithDelta(0.0, $counterClockwise['azimuth'], 0.000001);
        $this->assertLessThan(0, $counterClockwise['normal']['y']);
    }

    public function test_handles_concave_polygon_and_multiple_walls(): void
    {
        $polygon = [
            ['x' => 0.0, 'y' => 0.0], ['x' => 10.0, 'y' => 0.0], ['x' => 10.0, 'y' => 4.0],
            ['x' => 4.0, 'y' => 4.0], ['x' => 4.0, 'y' => 10.0], ['x' => 0.0, 'y' => 10.0],
        ];

        $top = $this->calculator->calculate($polygon, self::segment(0, 0, 10, 0), 0, 0.001);
        $innerRight = $this->calculator->calculate($polygon, self::segment(4, 4, 4, 10), 0, 0.001);

        $this->assertSame('N', $top['direction_8']);
        $this->assertSame('E', $innerRight['direction_8']);
    }

    public function test_rejects_zero_length_and_ambiguous_self_intersection(): void
    {
        try {
            $this->calculator->calculate($this->square(), self::segment(1, 1, 1, 1), 0, 0.001);
            $this->fail('Zero-length wall must fail.');
        } catch (CalculationException $exception) {
            $this->assertStringContainsString('нулев', $exception->getMessage());
        }

        $this->expectException(CalculationException::class);
        $this->calculator->calculate($this->square(), self::segment(2, 5, 8, 5), 0, 0.001);
    }

    private function square(): array
    {
        return [
            ['x' => 0.0, 'y' => 0.0],
            ['x' => 10.0, 'y' => 0.0],
            ['x' => 10.0, 'y' => 10.0],
            ['x' => 0.0, 'y' => 10.0],
        ];
    }

    private static function segment(float $x1, float $y1, float $x2, float $y2): array
    {
        return compact('x1', 'y1', 'x2', 'y2') + ['segment_key' => 'test'];
    }
}
