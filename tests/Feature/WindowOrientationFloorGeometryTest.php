<?php

namespace Tests\Feature;

use App\Models\Apartment;
use App\Models\Floor;
use App\Models\HousType;
use App\Services\WindowOrientation\FloorCoordinateSystemResolver;
use App\Services\WindowOrientation\FloorGeometryBuilder;
use App\Services\WindowOrientation\GeometryHashService;
use App\Services\WindowOrientation\LayoutFingerprintService;
use App\Services\WindowOrientation\SharedWallClassifier;
use App\Services\WindowOrientation\SvgPathParser;
use Illuminate\Support\Collection;
use PHPUnit\Framework\TestCase;

class WindowOrientationFloorGeometryTest extends TestCase
{
    public function test_build_retains_real_ids_labels_and_isolates_invalid_apartment(): void
    {
        $house = new class extends HousType {
            public function getRealityTypeId()
            {
                return 16;
            }
        };
        $house->id = 71;

        $floor = new Floor([
            'id' => 632,
            'hous_type_id' => 71,
            'entrance_number' => 1,
            'floor_number' => 3,
            'svg_content' => '<svg viewBox="0 0 3000 2075"></svg>',
        ]);
        $floor->setRelation('images', new Collection());
        $floor->setRelation('apartmentsAll', new Collection([
            new Apartment(['id' => 101, 'title' => 'Квартира №6', 'svg_content' => 'M0 0 L10 0 L10 10 L0 10 Z']),
            new Apartment(['id' => 102, 'title' => 'Машиноместо 2819', 'svg_content' => 'M10 0 L20 0 L20 10 L10 10 Z']),
            new Apartment(['id' => 103, 'title' => 'Сломанное место', 'svg_content' => 'M0 0 L10 0']),
        ]));

        $geometry = $this->builder()->build($house, $floor);

        $this->assertSame(632, $geometry['floorId']);
        $this->assertSame('6', $geometry['apartments'][0]['label']);
        $this->assertSame('Машиноместо 2819', $geometry['apartments'][1]['label']);
        $this->assertCount(2, $geometry['apartments']);
        $this->assertCount(1, $geometry['diagnostics']);
        $this->assertSame(103, $geometry['diagnostics'][0]['apartmentId']);
        $this->assertTrue($geometry['apartments'][0]['segments'][1]['shared']);
        $this->assertTrue($geometry['apartments'][1]['segments'][3]['shared']);
        $this->assertNotEmpty($geometry['geometryHash']);
        $this->assertNotEmpty($geometry['layoutFingerprint']);
        $this->assertNotEmpty($geometry['apartments'][0]['shapeKey']);
    }

    private function builder(): FloorGeometryBuilder
    {
        return new FloorGeometryBuilder(
            new SvgPathParser(),
            new FloorCoordinateSystemResolver(),
            new SharedWallClassifier(),
            new GeometryHashService(),
            new LayoutFingerprintService()
        );
    }
}
