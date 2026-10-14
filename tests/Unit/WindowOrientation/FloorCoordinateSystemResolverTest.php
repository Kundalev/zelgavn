<?php

namespace Tests\Unit\WindowOrientation;

use App\Models\Floor;
use App\Models\HousType;
use App\Services\WindowOrientation\FloorCoordinateSystemResolver;
use PHPUnit\Framework\TestCase;

class FloorCoordinateSystemResolverTest extends TestCase
{
    public function test_explicit_floor_svg_viewbox_wins(): void
    {
        $result = (new FloorCoordinateSystemResolver())->resolve(
            $this->house(16),
            new Floor(['svg_content' => '<svg viewBox="10 20 640 480"></svg>']),
            []
        );

        $this->assertSame(
            ['minX' => 10.0, 'minY' => 20.0, 'width' => 640.0, 'height' => 480.0, 'source' => 'floor_svg_viewbox'],
            $result
        );
    }

    public function test_parking_reality_type_uses_current_3000_by_2075_system(): void
    {
        $result = (new FloorCoordinateSystemResolver())->resolve(
            $this->house(16),
            new Floor(['svg_content' => null]),
            []
        );

        $this->assertSame(3000.0, $result['width']);
        $this->assertSame(2075.0, $result['height']);
        $this->assertSame('realty_type_16_default', $result['source']);
    }

    public function test_other_known_reality_types_use_current_standard_system(): void
    {
        $result = (new FloorCoordinateSystemResolver())->resolve(
            $this->house(3),
            new Floor(['svg_content' => null]),
            []
        );

        $this->assertSame(1115.0, $result['width']);
        $this->assertSame(900.0, $result['height']);
        $this->assertSame('standard_house_default', $result['source']);
    }

    public function test_missing_metadata_falls_back_to_padded_polygon_union(): void
    {
        $result = (new FloorCoordinateSystemResolver())->resolve(
            $this->house(0),
            new Floor(['svg_content' => '<svg viewBox="broken"></svg>']),
            [
                ['points' => [['x' => 10.0, 'y' => 20.0], ['x' => 110.0, 'y' => 70.0]]],
                ['points' => [['x' => -10.0, 'y' => 10.0], ['x' => 90.0, 'y' => 120.0]]],
            ]
        );

        $this->assertSame(-16.0, $result['minX']);
        $this->assertSame(4.0, $result['minY']);
        $this->assertSame(132.0, $result['width']);
        $this->assertSame(122.0, $result['height']);
        $this->assertSame('polygon_union_padded', $result['source']);
    }

    private function house(int $realityTypeId): HousType
    {
        $house = new class extends HousType {
            public int $testRealityTypeId = 0;

            public function getRealityTypeId()
            {
                return $this->testRealityTypeId;
            }
        };
        $house->testRealityTypeId = $realityTypeId;

        return $house;
    }
}
