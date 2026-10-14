<?php

namespace Tests\Unit\WindowOrientation;

use App\Models\Apartment;
use App\Models\Floor;
use App\Services\WindowOrientation\GeometryHashService;
use PHPUnit\Framework\TestCase;

class GeometryHashServiceTest extends TestCase
{
    public function test_apartment_hash_is_stable_and_changes_with_svg(): void
    {
        $service = new GeometryHashService();
        $a = new Apartment(['id' => 7, 'svg_content' => " M0 0\r\n L10 0 Z "]);
        $b = new Apartment(['id' => 7, 'svg_content' => 'M0 0 L10 0 Z']);
        $changed = new Apartment(['id' => 7, 'svg_content' => 'M0 0 L11 0 Z']);

        $this->assertSame($service->apartmentHash($a), $service->apartmentHash($b));
        $this->assertNotSame($service->apartmentHash($a), $service->apartmentHash($changed));
    }

    public function test_floor_hash_is_order_independent_but_tracks_relevant_geometry(): void
    {
        $service = new GeometryHashService();
        $floor = new Floor(['id' => 9, 'entrance_number' => 2, 'floor_number' => 4, 'svg_content' => '<svg />']);
        $viewBox = ['minX' => 0.0, 'minY' => 0.0, 'width' => 1115.0, 'height' => 900.0, 'source' => 'test'];
        $a = [['apartmentId' => 2, 'svgHash' => 'b'], ['apartmentId' => 1, 'svgHash' => 'a']];
        $b = array_reverse($a);

        $base = $service->floorHash($floor, $a, $viewBox);
        $this->assertSame($base, $service->floorHash($floor, $b, $viewBox));

        $floor->entrance_number = 3;
        $this->assertNotSame($base, $service->floorHash($floor, $a, $viewBox));
        $floor->entrance_number = 2;
        $this->assertNotSame($base, $service->floorHash($floor, [['apartmentId' => 1, 'svgHash' => 'changed']], $viewBox));
        $this->assertNotSame($base, $service->floorHash($floor, $a, array_replace($viewBox, ['width' => 1200.0])));
    }
}
