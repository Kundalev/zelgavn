<?php

namespace Tests\Unit\WindowOrientation;

use App\Services\WindowOrientation\LayoutFingerprintService;
use PHPUnit\Framework\TestCase;

class LayoutFingerprintServiceTest extends TestCase
{
    public function test_layout_fingerprint_ignores_ids_titles_and_apartment_order(): void
    {
        $service = new LayoutFingerprintService();
        $viewBox = ['minX' => 0.0, 'minY' => 0.0, 'width' => 100.0, 'height' => 50.0];
        $first = [
            $this->apartment(10, 'A', [[0, 0], [20, 0], [20, 20], [0, 20]]),
            $this->apartment(11, 'B', [[20, 0], [40, 0], [40, 20], [20, 20]]),
        ];
        $second = [
            $this->apartment(999, 'Другое имя', [[20, 0], [40, 0], [40, 20], [20, 20]]),
            $this->apartment(998, 'Ещё одно имя', [[0, 0], [20, 0], [20, 20], [0, 20]]),
        ];

        $this->assertSame($service->layoutFingerprint($viewBox, $first), $service->layoutFingerprint($viewBox, $second));
    }

    public function test_layout_fingerprint_keeps_absolute_geometry_and_viewbox_significant(): void
    {
        $service = new LayoutFingerprintService();
        $viewBox = ['minX' => 0.0, 'minY' => 0.0, 'width' => 100.0, 'height' => 50.0];
        $base = [$this->apartment(1, 'A', [[0, 0], [20, 0], [20, 20], [0, 20]])];
        $shifted = [$this->apartment(2, 'B', [[1, 0], [21, 0], [21, 20], [1, 20]])];
        $mirrored = [$this->apartment(3, 'C', [[100, 0], [80, 0], [80, 20], [100, 20]])];

        $this->assertNotSame($service->layoutFingerprint($viewBox, $base), $service->layoutFingerprint($viewBox, $shifted));
        $this->assertNotSame($service->layoutFingerprint($viewBox, $base), $service->layoutFingerprint($viewBox, $mirrored));
        $this->assertNotSame(
            $service->layoutFingerprint($viewBox, $base),
            $service->layoutFingerprint(['minX' => 0.0, 'minY' => 0.0, 'width' => 101.0, 'height' => 50.0], $base)
        );
    }

    public function test_apartment_shape_key_ignores_identity_but_not_absolute_coordinates(): void
    {
        $service = new LayoutFingerprintService();
        $first = $this->apartment(10, 'A', [[0, 0], [20, 0], [20, 20], [0, 20]]);
        $renamed = $this->apartment(99, 'B', [[0, 0], [20, 0], [20, 20], [0, 20]]);
        $shifted = $this->apartment(10, 'A', [[1, 0], [21, 0], [21, 20], [1, 20]]);

        $this->assertSame($service->apartmentShapeKey($first), $service->apartmentShapeKey($renamed));
        $this->assertNotSame($service->apartmentShapeKey($first), $service->apartmentShapeKey($shifted));
    }

    public function test_shape_key_ignores_polygon_start_point_and_drawing_direction(): void
    {
        $service = new LayoutFingerprintService();
        $clockwise = $this->apartment(1, 'A', [[0, 0], [20, 0], [20, 20], [0, 20]]);
        $differentStart = $this->apartment(2, 'B', [[20, 20], [0, 20], [0, 0], [20, 0]]);

        $this->assertSame($service->apartmentShapeKey($clockwise), $service->apartmentShapeKey($differentStart));
    }

    private function apartment(int $id, string $title, array $points): array
    {
        return [
            'apartmentId' => $id,
            'title' => $title,
            'label' => $title,
            'svgHash' => hash('sha256', $title),
            'polygons' => [[
                'points' => array_map(static fn (array $point): array => ['x' => (float) $point[0], 'y' => (float) $point[1]], $points),
                'segments' => [],
                'closed' => true,
            ]],
        ];
    }
}
