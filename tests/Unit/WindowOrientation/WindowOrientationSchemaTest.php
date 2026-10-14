<?php

namespace Tests\Unit\WindowOrientation;

use App\Models\WindowOrientation\EntranceConfig;
use PHPUnit\Framework\TestCase;

class WindowOrientationSchemaTest extends TestCase
{
    private string $projectRoot;

    protected function setUp(): void
    {
        parent::setUp();
        $this->projectRoot = dirname(__DIR__, 3);
    }

    public function test_entrance_key_is_stable_for_numbered_and_unnumbered_groups(): void
    {
        $this->assertSame('number:1', EntranceConfig::keyFor(1));
        $this->assertSame('number:12', EntranceConfig::keyFor(12));
        $this->assertSame('none', EntranceConfig::keyFor(null));
    }

    public function test_experimental_migrations_define_isolated_tables_and_uniqueness(): void
    {
        $files = [
            '2026_09_29_100000_create_window_orientation_entrance_configs_table.php' => [
                "Schema::create('window_orientation_entrance_configs'",
                "unique(['house_id', 'entrance_key']",
            ],
            '2026_09_29_100100_create_window_orientation_floor_configs_table.php' => [
                "Schema::create('window_orientation_floor_configs'",
                "unique('floor_id')",
            ],
            '2026_09_29_100200_create_window_orientation_wall_marks_table.php' => [
                "Schema::create('window_orientation_wall_marks'",
                "unique( ['floor_config_id', 'apartment_id', 'segment_key']",
            ],
            '2026_09_29_100300_create_window_orientation_results_table.php' => [
                "Schema::create('window_orientation_results'",
                "unique(['floor_config_id', 'apartment_id']",
            ],
            '2026_09_30_110000_create_window_orientation_house_layouts_table.php' => [
                "Schema::create('window_orientation_house_layouts'",
                "unique('house_id')",
                "json('horizontal_layout_json')->nullable()",
                "json('map_placement_json')->nullable()",
            ],
        ];

        foreach ($files as $file => $needles) {
            $path = $this->projectRoot . '/database/migrations/' . $file;
            $this->assertFileExists($path);
            $source = file_get_contents($path);
            $normalized = preg_replace('/\s+/', ' ', $source);
            foreach ($needles as $needle) {
                $this->assertStringContainsString($needle, $normalized, $file);
            }
            $this->assertStringContainsString('cascadeOnDelete()', $source, $file);
            $this->assertStringContainsString('dropIfExists', $source, $file);
        }
    }
}
