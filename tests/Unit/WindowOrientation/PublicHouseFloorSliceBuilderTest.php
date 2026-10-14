<?php

namespace Tests\Unit\WindowOrientation;

use App\Models\Floor;
use App\Services\WindowOrientation\CalculationException;
use App\Services\WindowOrientation\PublicHouseFloorSliceBuilder;
use Illuminate\Support\Collection;
use PHPUnit\Framework\TestCase;

class PublicHouseFloorSliceBuilderTest extends TestCase
{
    public function test_it_uses_actual_floor_geometry_without_moving_reference_layers(): void
    {
        $savedLayers = [
            'number:1' => $this->savedLayer(101, 11.0),
            'number:2' => $this->savedLayer(201, 22.0),
            'number:3' => $this->savedLayer(301, 33.0),
        ];
        $floors = new Collection([
            $this->floor(101, 1, 1),
            $this->floor(103, 3, 1),
            $this->floor(108, 8, 1),
            $this->floor(201, 1, 2),
            $this->floor(203, 3, 2),
            $this->floor(206, 6, 2),
            $this->floor(301, 1, 3),
            $this->floor(307, 7, 3),
        ]);

        $slice = (new PublicHouseFloorSliceBuilder())->build(
            $savedLayers,
            $floors,
            3,
            fn (Floor $floor): array => $this->geometry((int) $floor->id)
        );

        $this->assertSame(3, $slice['floorNumber']);
        $this->assertSame(8, $slice['topFloorNumber']);
        $this->assertCount(3, $slice['layers']);

        $first = $slice['layers'][0];
        $this->assertSame(101, $first['sourceFloorId']);
        $this->assertSame(103, $first['levelFloorId']);
        $this->assertSame(3, $first['levelFloorNumber']);
        $this->assertTrue($first['activeAtLevel']);
        $this->assertSame(8, $first['topFloorNumber']);
        $this->assertSame(101.0, $first['polygons'][0][0]['x']);
        $this->assertSame(103.0, $first['levelPolygons'][0][0]['x']);
        $this->assertSame(11.0, $first['x']);

        $second = $slice['layers'][1];
        $this->assertSame(201.0, $second['polygons'][0][0]['x']);
        $this->assertSame(203.0, $second['levelPolygons'][0][0]['x']);
        $this->assertSame(6, $second['topFloorNumber']);
        $this->assertSame(22.0, $second['x']);

        $third = $slice['layers'][2];
        $this->assertSame(301, $third['sourceFloorId']);
        $this->assertNull($third['levelFloorId']);
        $this->assertNull($third['levelFloorNumber']);
        $this->assertFalse($third['activeAtLevel']);
        $this->assertSame(7, $third['topFloorNumber']);
        $this->assertSame([], $third['levelPolygons']);
        $this->assertSame(301.0, $third['polygons'][0][0]['x']);
        $this->assertSame(33.0, $third['x']);
    }

    public function test_it_fits_a_floor_drawn_at_another_scale_onto_its_entrance_typical_floor(): void
    {
        $typical = [[60.0, 100.0, 100.0, 300.0, 200.0], [40.0, 300.0, 100.0, 400.0, 200.0]];
        $geometries = [
            101 => $this->drawnFloor(101, [[70.0, 100.0, 100.0, 400.0, 250.0]]),
            102 => $this->drawnFloor(102, $typical),
            103 => $this->drawnFloor(103, $typical),
            104 => $this->drawnFloor(104, $typical),
            105 => $this->drawnFloor(105, $typical, 0.8, 50.0, 20.0),
        ];
        $floors = new Collection([
            $this->floor(101, 1, 1),
            $this->floor(102, 2, 1),
            $this->floor(103, 3, 1),
            $this->floor(104, 4, 1),
            $this->floor(105, 5, 1),
        ]);

        $slice = (new PublicHouseFloorSliceBuilder())->build(
            ['number:1' => $this->savedLayer(101, 0.0)],
            $floors,
            5,
            fn (Floor $floor): array => $geometries[(int) $floor->id]
        );

        $layer = $slice['layers'][0];
        $this->assertEqualsWithDelta(1.25, $layer['levelAlignment']['scale'], 1e-9);
        $this->assertEqualsWithDelta(100.0, $layer['levelPolygons'][0][0]['x'], 1e-9);
        $this->assertEqualsWithDelta(100.0, $layer['levelPolygons'][0][0]['y'], 1e-9);
        $this->assertEqualsWithDelta(400.0, $layer['levelPolygons'][1][2]['x'], 1e-9);

        $transforms = PublicHouseFloorSliceBuilder::typicalFloorTransforms(
            $floors,
            fn (Floor $floor): array => $geometries[(int) $floor->id]
        );
        $this->assertTrue($transforms[105]['fitted']);
        $this->assertFalse($transforms[101]['fitted']);
        $this->assertSame(1.0, $transforms[101]['scale']);
        $this->assertEqualsWithDelta(1.0, $transforms[103]['scale'], 1e-9);
    }

    public function test_every_layer_carries_its_entrance_typical_floor_as_the_outline_to_cut_by(): void
    {
        $typical = [[60.0, 100.0, 100.0, 300.0, 200.0], [40.0, 300.0, 100.0, 400.0, 200.0]];
        $geometries = [
            101 => $this->drawnFloor(101, [[70.0, 100.0, 100.0, 400.0, 250.0]]),
            102 => $this->drawnFloor(102, $typical),
            103 => $this->drawnFloor(103, $typical),
            104 => $this->drawnFloor(104, $typical),
            105 => $this->drawnFloor(105, $typical, 0.8, 50.0, 20.0),
        ];
        $floors = new Collection([
            $this->floor(101, 1, 1),
            $this->floor(102, 2, 1),
            $this->floor(103, 3, 1),
            $this->floor(104, 4, 1),
            $this->floor(105, 5, 1),
        ]);
        $geometryFor = fn (Floor $floor): array => $geometries[(int) $floor->id];

        $this->assertSame(103, PublicHouseFloorSliceBuilder::typicalFloorId($floors, $geometryFor));
        $transforms = PublicHouseFloorSliceBuilder::typicalFloorTransforms($floors, $geometryFor);
        $this->assertTrue($transforms[103]['typical']);
        $this->assertFalse($transforms[102]['typical']);
        $this->assertFalse($transforms[101]['typical']);

        // the first floor has a terrace (to y 250), the outline is the typical floor's, in the first floor's drawing
        $slice = (new PublicHouseFloorSliceBuilder())->build(['number:1' => $this->savedLayer(101, 0.0)], $floors, 1, $geometryFor);
        $body = $slice['layers'][0]['bodyPolygons'];
        $this->assertCount(2, $body);
        $this->assertEqualsWithDelta(['x' => 100.0, 'y' => 100.0], $body[0][0], 1e-9);
        $this->assertEqualsWithDelta(['x' => 400.0, 'y' => 200.0], $body[1][2], 1e-9);
        $this->assertSame(250.0, $slice['layers'][0]['levelPolygons'][0][2]['y']);
    }

    public function test_floors_without_usable_geometry_have_no_typical_floor_and_a_single_floor_outlines_itself(): void
    {
        $geometries = [201 => $this->drawnFloor(201, [[70.0, 10.0, 20.0, 30.0, 40.0]])];
        $geometries[201]['diagnostics'] = ['broken'];
        $geometries[202] = $this->drawnFloor(202, [[50.0, 10.0, 20.0, 30.0, 40.0]]);
        $floors = new Collection([$this->floor(201, 1, 2)]);
        $geometryFor = fn (Floor $floor): array => $geometries[(int) $floor->id];

        $this->assertNull(PublicHouseFloorSliceBuilder::typicalFloorId($floors, $geometryFor));

        $single = new Collection([$this->floor(202, 1, 2)]);
        $slice = (new PublicHouseFloorSliceBuilder())->build(
            ['number:2' => $this->savedLayer(202, 0.0)],
            $single,
            1,
            fn (Floor $floor): array => $geometries[(int) $floor->id]
        );
        $this->assertSame($slice['layers'][0]['polygons'], $slice['layers'][0]['bodyPolygons']);
    }

    public function test_it_rebases_level_points_into_the_saved_source_view_box(): void
    {
        $builder = new PublicHouseFloorSliceBuilder();

        $rebased = $builder->rebasePoints(
            [['x' => 10.0, 'y' => 20.0], ['x' => 60.0, 'y' => 70.0]],
            ['minX' => 10.0, 'minY' => 20.0, 'width' => 50.0, 'height' => 50.0],
            ['minX' => 0.0, 'minY' => 0.0, 'width' => 100.0, 'height' => 100.0]
        );

        $this->assertSame([
            ['x' => 0.0, 'y' => 0.0],
            ['x' => 100.0, 'y' => 100.0],
        ], $rebased);
    }

    public function test_it_rejects_incompatible_view_box_aspect_ratios(): void
    {
        $this->expectException(CalculationException::class);

        (new PublicHouseFloorSliceBuilder())->rebasePoints(
            [['x' => 0.0, 'y' => 0.0]],
            ['minX' => 0.0, 'minY' => 0.0, 'width' => 100.0, 'height' => 50.0],
            ['minX' => 0.0, 'minY' => 0.0, 'width' => 100.0, 'height' => 100.0]
        );
    }

    private function floor(int $id, int $floorNumber, int $entranceNumber): Floor
    {
        return new Floor([
            'id' => $id,
            'hous_type_id' => 98,
            'floor_number' => $floorNumber,
            'entrance_number' => $entranceNumber,
        ]);
    }

    private function savedLayer(int $sourceFloorId, float $x): array
    {
        return [
            'sourceFloorId' => $sourceFloorId,
            'geometryHash' => 'hash-' . $sourceFloorId,
            'x' => $x,
            'y' => 4.0,
            'rotation' => 5.0,
            'scale' => 1.2,
            'flipX' => false,
            'flipY' => true,
        ];
    }

    /** @param array<int, array{float, float, float, float, float}> $flats area, minX, minY, maxX, maxY */
    private function drawnFloor(int $floorId, array $flats, float $scale = 1.0, float $shiftX = 0.0, float $shiftY = 0.0): array
    {
        $apartments = [];
        foreach ($flats as $index => [$area, $minX, $minY, $maxX, $maxY]) {
            [$minX, $minY, $maxX, $maxY] = [
                $minX * $scale + $shiftX,
                $minY * $scale + $shiftY,
                $maxX * $scale + $shiftX,
                $maxY * $scale + $shiftY,
            ];
            $apartments[] = [
                'apartmentId' => $floorId * 10 + $index,
                'area' => $area,
                'bbox' => ['minX' => $minX, 'minY' => $minY, 'maxX' => $maxX, 'maxY' => $maxY],
                'polygons' => [[
                    'points' => [
                        ['x' => $minX, 'y' => $minY],
                        ['x' => $maxX, 'y' => $minY],
                        ['x' => $maxX, 'y' => $maxY],
                        ['x' => $minX, 'y' => $maxY],
                    ],
                ]],
            ];
        }

        return [
            'geometryHash' => 'hash-' . $floorId,
            'diagnostics' => [],
            'viewBox' => ['minX' => 0.0, 'minY' => 0.0, 'width' => 400.0, 'height' => 400.0],
            'apartments' => $apartments,
        ];
    }

    private function geometry(int $floorId): array
    {
        return [
            'geometryHash' => 'hash-' . $floorId,
            'diagnostics' => [],
            'viewBox' => ['minX' => 0.0, 'minY' => 0.0, 'width' => 400.0, 'height' => 400.0],
            'apartments' => [[
                'polygons' => [[
                    'points' => [
                        ['x' => (float) $floorId, 'y' => 0.0],
                        ['x' => (float) $floorId + 10.0, 'y' => 0.0],
                        ['x' => (float) $floorId + 10.0, 'y' => 10.0],
                    ],
                ]],
            ]],
        ];
    }
}
