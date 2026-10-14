<?php

namespace Tests\Feature;

use PHPUnit\Framework\TestCase;

class WindowOrientationPublicToggleTest extends TestCase
{
    private string $root;

    protected function setUp(): void
    {
        parent::setUp();
        $this->root = dirname(__DIR__, 2);
    }

    public function test_toggle_storage_defaults_existing_houses_to_disabled(): void
    {
        $migrationPath = $this->root . '/database/migrations/2026_10_01_120000_add_public_enabled_to_window_orientation_house_layouts_table.php';
        $modelPath = $this->root . '/app/Models/WindowOrientation/HouseLayout.php';

        $this->assertFileExists($migrationPath);
        $migration = file_get_contents($migrationPath);
        $model = file_get_contents($modelPath);

        $this->assertStringContainsString("boolean('is_public_enabled')->default(false)", $migration);
        $this->assertStringContainsString("'is_public_enabled'", $model);
        $this->assertStringContainsString("'is_public_enabled' => 'boolean'", $model);
    }

    public function test_admin_endpoint_validates_and_persists_the_house_toggle(): void
    {
        $requestPath = $this->root . '/app/Http/Requests/Admin/WindowOrientation/StorePublicVisibilityRequest.php';
        $controller = file_get_contents($this->root . '/app/Http/Controllers/Admin/WindowOrientationLabController.php');
        $service = file_get_contents($this->root . '/app/Services/WindowOrientation/WindowOrientationLabService.php');
        $routes = file_get_contents($this->root . '/routes/admin.php');

        $this->assertFileExists($requestPath);
        $request = file_get_contents($requestPath);

        $this->assertStringContainsString("'public_enabled' => ['required', 'boolean']", $request);
        $this->assertStringContainsString('function storeVisibility(', $controller);
        $this->assertStringContainsString("validated('public_enabled')", $controller);
        $this->assertStringContainsString('function savePublicVisibility(', $service);
        $this->assertStringContainsString("'publicEnabled' => (bool)", $service);
        $this->assertStringContainsString("name('visibility.store')", $routes);
    }

    public function test_admin_tab_renders_two_radios_and_auto_saves_changes(): void
    {
        $partial = file_get_contents($this->root . '/resources/views/admin/hous-types/partials/window_orientation_lab.blade.php');
        $javascript = file_get_contents($this->root . '/public/assets/admin/js/window-orientation-lab-house-svg.js');
        $css = file_get_contents($this->root . '/public/assets/admin/css/window-orientation-lab-house-svg.css');

        $this->assertStringContainsString('data-visibility-url', $partial);
        $this->assertStringContainsString('Вывести вид из окон', $javascript);
        $this->assertStringContainsString('data-wol-public-visibility', $javascript);
        $this->assertStringContainsString('type="radio"', $javascript);
        $this->assertStringContainsString("public_enabled: enabled", $javascript);
        $this->assertStringContainsString("method: 'POST'", $javascript);
        $this->assertStringContainsString('.wol-public-visibility', $css);
    }

}
