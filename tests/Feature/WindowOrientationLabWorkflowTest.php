<?php

namespace Tests\Feature;

use PHPUnit\Framework\TestCase;

class WindowOrientationLabWorkflowTest extends TestCase
{
    private string $root;

    protected function setUp(): void
    {
        parent::setUp();
        $this->root = dirname(__DIR__, 2);
    }

    public function test_service_contains_ownership_stale_and_experimental_write_guards(): void
    {
        $source = file_get_contents($this->root . '/app/Services/WindowOrientation/WindowOrientationLabService.php');

        $this->assertStringContainsString('assertFloorOwnership', $source);
        $this->assertStringContainsString('hash_equals($geometry[\'geometryHash\'], $geometryHash)', $source);
        $this->assertStringContainsString('StaleGeometryException', $source);
        $this->assertStringContainsString("HOUSE_COMPASS_KEY = 'house'", $source);
        $this->assertStringContainsString('layoutFingerprint', $source);
        $this->assertStringContainsString('layoutGroup', $source);
        $this->assertStringContainsString('FloorPreviewBuilder', $source);
        $this->assertStringContainsString('houseMapPreview', $source);
        $this->assertStringContainsString("'tileUrl' => '/assets/map/{z}/{x}x{y}.jpg'", $source);
        $this->assertStringContainsString("'map' =>", $source);
        $this->assertStringContainsString('coordinates_real', $source);
        $this->assertStringContainsString("'mainImageUrl'", $source);
        $this->assertStringContainsString("getUrl('index')", $source);
        $this->assertStringContainsString("with(['wallMarks', 'results'])", $source);
        $this->assertStringContainsString('DB::transaction', $source);
        $this->assertStringNotContainsString('floors.azimut', $source);
        $this->assertStringNotContainsString("Apartment::query()->update", $source);
    }

    public function test_requests_limit_angles_hashes_and_payload_size(): void
    {
        $compasses = file_get_contents($this->root . '/app/Http/Requests/Admin/WindowOrientation/StoreCompassesRequest.php');
        $marks = file_get_contents($this->root . '/app/Http/Requests/Admin/WindowOrientation/StoreWallMarksRequest.php');
        $layoutPath = $this->root . '/app/Http/Requests/Admin/WindowOrientation/StoreHouseLayoutRequest.php';
        $this->assertFileExists($layoutPath);
        $layout = file_get_contents($layoutPath);

        $this->assertStringContainsString("'lt:360'", $compasses);
        $this->assertStringContainsString("'min:0'", $compasses);
        $this->assertStringContainsString("'north_angle_deg'", $compasses);
        $this->assertStringNotContainsString("'items'", $compasses);
        $this->assertStringContainsString('{64}', $marks);
        $this->assertStringContainsString("'max:5000'", $marks);
        $this->assertStringContainsString("'horizontal_layout.layers'", $layout);
        $this->assertStringContainsString("'max:100'", $layout);
        $this->assertStringContainsString("'map_placement.corners'", $layout);
        $this->assertStringContainsString("'size:4'", $layout);
        $this->assertStringContainsString("'map_placement.floorVector.x'", $layout);
        $this->assertStringContainsString("'map_placement.floorVector.y'", $layout);
        $this->assertStringContainsString("'map_placement.heightTop.x'", $layout);
        $this->assertStringContainsString("'map_placement.heightTop.y'", $layout);
        $this->assertStringContainsString("'map_placement.heightBottom.x'", $layout);
        $this->assertStringContainsString("'map_placement.heightBottom.y'", $layout);
    }

    public function test_controller_exposes_consistent_json_contract_and_conflict_status(): void
    {
        $source = file_get_contents($this->root . '/app/Http/Controllers/Admin/WindowOrientationLabController.php');

        $this->assertStringContainsString("['ok' => true, 'data' => \$data, 'errors' => []]", $source);
        $this->assertStringContainsString('Response::HTTP_CONFLICT', $source);
        $this->assertStringContainsString("validated('north_angle_deg')", $source);
        foreach (['dashboard', 'storeCompasses', 'storeHouseLayout', 'editor', 'geometry', 'storeMarks', 'calculate', 'resetFloor'] as $method) {
            $this->assertStringContainsString("function {$method}(", $source);
        }
    }

    public function test_all_routes_are_nested_under_admin_and_feature_middleware(): void
    {
        $source = file_get_contents($this->root . '/routes/admin.php');

        $this->assertStringContainsString("prefix('window-orientation-lab')", $source);
        $this->assertStringContainsString('EnsureWindowOrientationLabEnabled::class', $source);
        foreach (['dashboard', 'compasses.store', 'layout.store', 'floors.editor', 'floors.geometry', 'floors.marks.store', 'floors.calculate', 'floors.reset'] as $name) {
            $this->assertStringContainsString("name('{$name}')", $source);
        }
    }

    public function test_house_layout_is_persisted_by_the_isolated_experimental_model(): void
    {
        $service = file_get_contents($this->root . '/app/Services/WindowOrientation/WindowOrientationLabService.php');
        $modelPath = $this->root . '/app/Models/WindowOrientation/HouseLayout.php';

        $this->assertFileExists($modelPath);
        $model = file_get_contents($modelPath);
        $this->assertStringContainsString("window_orientation_house_layouts", $model);
        $this->assertStringContainsString("'horizontal_layout_json' => 'array'", $model);
        $this->assertStringContainsString("'map_placement_json' => 'array'", $model);
        $this->assertStringContainsString('function saveHouseLayout(', $service);
        $this->assertStringContainsString("'layout' =>", $service);
    }
}
