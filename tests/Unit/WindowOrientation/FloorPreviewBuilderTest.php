<?php

namespace Tests\Unit\WindowOrientation;

use App\Services\WindowOrientation\FloorPreviewBuilder;
use PHPUnit\Framework\TestCase;

class FloorPreviewBuilderTest extends TestCase
{
    public function test_it_builds_a_compact_floor_preview_with_marks_and_directions(): void
    {
        $geometry = [
            'viewBox' => ['minX' => 0, 'minY' => 0, 'width' => 100, 'height' => 50],
            'backgroundUrl' => '/storage/floors/first-floor.webp',
            'geometryHash' => 'heavy-data-must-not-leak',
            'apartments' => [[
                'apartmentId' => 17,
                'label' => '68',
                'bbox' => ['minX' => 10, 'minY' => 10, 'width' => 30, 'height' => 20],
                'polygons' => [['points' => [['x' => 10, 'y' => 10], ['x' => 40, 'y' => 10], ['x' => 40, 'y' => 30]]]],
                'segments' => [['segment_key' => 'unused']],
                'warnings' => ['unused'],
            ]],
        ];
        $marks = [[
            'apartment_id' => 17,
            'x1' => 10,
            'y1' => 10,
            'x2' => 40,
            'y2' => 10,
        ]];
        $results = [[
            'apartment_id' => 17,
            'results_json' => [[
                'direction_8' => 'СВ',
                'azimuth' => 45.25,
                'midpoint' => ['x' => 25, 'y' => 10],
                'normal' => ['x' => 0, 'y' => -1],
                'segment_key' => 'unused',
            ]],
        ]];

        $preview = (new FloorPreviewBuilder())->build($geometry, $marks, $results);

        $this->assertSame($geometry['viewBox'], $preview['viewBox']);
        $this->assertSame('/storage/floors/first-floor.webp', $preview['backgroundUrl']);
        $this->assertSame(17, $preview['apartments'][0]['apartmentId']);
        $this->assertSame('68', $preview['apartments'][0]['label']);
        $this->assertSame($geometry['apartments'][0]['polygons'][0]['points'], $preview['apartments'][0]['polygons'][0]);
        $this->assertSame(17, $preview['markedWalls'][0]['apartmentId']);
        $this->assertSame('СВ', $preview['directions'][0]['direction']);
        $this->assertSame(45.25, $preview['directions'][0]['azimuth']);
        $this->assertSame(['x' => 0.0, 'y' => -1.0], $preview['directions'][0]['normal']);
        $this->assertArrayNotHasKey('geometryHash', $preview);
        $this->assertArrayNotHasKey('segments', $preview['apartments'][0]);
        $this->assertArrayNotHasKey('warnings', $preview['apartments'][0]);
    }
}
