<?php

namespace Tests\Feature;

use PHPUnit\Framework\TestCase;

class WindowOrientationLabEditorMarkupTest extends TestCase
{
    public function test_editor_contains_required_working_and_diagnostic_regions(): void
    {
        $root = dirname(__DIR__, 2);
        $source = file_get_contents($root . '/resources/views/admin/window-orientation-lab/editor.blade.php');

        foreach (['data-geometry-url', 'data-marks-url', 'data-calculate-url', 'data-reset-url'] as $attribute) {
            $this->assertStringContainsString($attribute, $source);
        }
        foreach (['wol-editor__svg', 'wol-results', 'wol-diagnostics', 'wol-debug', 'wol-reset-confirm'] as $class) {
            $this->assertStringContainsString($class, $source);
        }
        $this->assertStringContainsString('Вернуться к дому', $source);
        $this->assertMatchesRegularExpression('/<a[^>]*class="[^"]*btn[^"]*"[^>]*>[^<]*Вернуться к дому/u', $source);
        $this->assertStringContainsString("?tab={{ str_slug('Ориентация окон — TEST') }}", $source);
        $this->assertStringContainsString('Показать все стены', $source);
        $this->assertStringContainsString('Сохранить черновик', $source);
        $this->assertStringContainsString('Сохранить макет', $source);
        $this->assertDoesNotMatchRegularExpression('/<button[^>]*data-wol-calculate/i', $source);
        $this->assertStringContainsString('одинаковой типовой схемой', $source);
        $this->assertDoesNotMatchRegularExpression('/<button(?![^>]*type="button")/i', $source);
    }

    public function test_editor_javascript_does_not_bind_removed_calculate_button(): void
    {
        $root = dirname(__DIR__, 2);
        $source = file_get_contents($root . '/public/assets/admin/js/window-orientation-lab.js');

        $this->assertStringNotContainsString("querySelector('[data-wol-calculate]')", $source);
        $this->assertStringContainsString("querySelector('[data-wol-save-marks]')", $source);
        $this->assertStringContainsString("querySelector('[data-wol-save-layout]')", $source);
    }
}
