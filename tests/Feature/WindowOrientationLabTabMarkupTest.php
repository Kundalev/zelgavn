<?php

namespace Tests\Feature;

use PHPUnit\Framework\TestCase;

class WindowOrientationLabTabMarkupTest extends TestCase
{
    public function test_tab_root_has_endpoints_accessible_status_and_no_nested_form(): void
    {
        $root = dirname(__DIR__, 2);
        $source = file_get_contents($root . '/resources/views/admin/hous-types/partials/window_orientation_lab.blade.php');

        $this->assertStringContainsString('data-dashboard-url', $source);
        $this->assertStringContainsString('data-compasses-url', $source);
        $this->assertStringContainsString('data-editor-base-url', $source);
        $this->assertStringContainsString('aria-live="polite"', $source);
        $this->assertStringContainsString('wol-step', $source);
        $this->assertStringContainsString('Компас дома', $source);
        $this->assertStringNotContainsString('<form', strtolower($source));
        $this->assertDoesNotMatchRegularExpression('/<button(?![^>]*type="button")/i', $source);
    }

    public function test_assets_are_non_minified_isolated_and_define_idempotent_initializer(): void
    {
        $root = dirname(__DIR__, 2);
        $js = file_get_contents($root . '/public/assets/admin/js/window-orientation-lab-house-svg.js');
        $css = file_get_contents($root . '/public/assets/admin/css/window-orientation-lab-house-svg.css');

        $this->assertStringContainsString('window.WindowOrientationLab', $js);
        $this->assertStringContainsString('init(root)', $js);
        $this->assertStringContainsString('pjax:complete', $js);
        $this->assertStringContainsString('типов', $js);
        $this->assertStringContainsString('data-wol-house-compass', $js);
        $this->assertStringContainsString('group.statusLabel', $js);
        $this->assertStringContainsString('group.savedFloorCount', $js);
        $this->assertStringContainsString('group.calculatedFloorCount', $js);
        $this->assertStringContainsString('function dashboardProgress(data)', $js);
        $this->assertStringContainsString("group.status === 'ready'", $js);
        $this->assertStringContainsString('Макет дома готов', $js);
        $this->assertStringContainsString('wol-house-assembly', $js);
        $this->assertStringContainsString('wol-house-assembly__svg', $js);
        $this->assertStringContainsString('Детальные планы этажей', $js);
        $this->assertStringContainsString('function houseFloorSvgMarkup', $js);
        $this->assertStringContainsString('function houseOutlineMarkup', $js);
        $this->assertStringContainsString('wol-house-outline__shape', $js);
        $this->assertStringContainsString('Единый контур дома', $js);
        $this->assertStringContainsString('function entranceFloorLevels', $js);
        $this->assertStringContainsString('нет квартир', $js);
        $this->assertStringNotContainsString('maxFloorCount', $js);
        $this->assertStringContainsString('floor.preview', $js);
        $this->assertStringContainsString('stepState(root, progress.current, progress.completeThrough)', $js);
        $this->assertStringContainsString('.wol-root', $css);
        $this->assertStringContainsString('.wol-house-assembly', $css);
        $this->assertStringContainsString('.wol-house-assembly__svg', $css);
        $this->assertStringContainsString('.wol-house-outline', $css);
        $this->assertStringContainsString('.wol-house-outline__shape', $css);
        $this->assertStringContainsString('.wol-house-floor', $css);
        $this->assertStringContainsString('.wol-house-floor__svg', $css);
        $this->assertStringContainsString('function horizontalHousePlanMarkup', $js);
        $this->assertStringContainsString('function bindHorizontalHousePlan', $js);
        $this->assertStringContainsString('wol:horizontal-house-plan:', $js);
        $this->assertStringContainsString('sourceFloorId', $js);
        $this->assertStringContainsString('geometryHash', $js);
        $this->assertStringContainsString('data-wol-house-plan', $js);
        $this->assertStringContainsString('data-wol-horizontal-source', $js);
        $this->assertStringContainsString('Сохранить макет на сервере', $js);
        $this->assertStringContainsString('Сохранить привязку на сервере', $js);
        $this->assertStringContainsString("'/layout'", $js);
        $this->assertStringContainsString('preferredStoredLayout', $js);
        $this->assertStringContainsString('floor.preview.backgroundUrl', $js);
        $this->assertStringContainsString('wol-horizontal-plan__background', $js);
        $this->assertStringContainsString('.wol-root .wol-horizontal-plan', $css);
        $this->assertStringContainsString('.wol-root .wol-horizontal-plan__canvas', $css);
        $this->assertStringContainsString('.wol-root .wol-horizontal-plan__background', $css);
        $this->assertStringContainsString('function loadLeaflet', $js);
        $this->assertStringContainsString('function bindHouseMapPreview', $js);
        $this->assertStringContainsString('data-wol-leaflet-map', $js);
        $this->assertStringContainsString('L.tileLayer', $js);
        $this->assertStringContainsString('L.circleMarker', $js);
        $this->assertStringContainsString('map.tileUrl', $js);
        $this->assertStringContainsString('.wol-root .wol-horizontal-plan__map', $css);
        $this->assertStringContainsString('.wol-root .wol-horizontal-plan__map-canvas', $css);
        $this->assertStringContainsString('map.mainImageUrl', $js);
        $this->assertStringContainsString('wol-horizontal-plan__house-photo', $js);
        $this->assertStringContainsString('Внешний вид дома', $js);
        $this->assertStringContainsString('.wol-root .wol-horizontal-plan__house-photo', $css);
        $this->assertStringContainsString('.wol-root .wol-horizontal-plan__house-photo-image', $css);
        foreach (['ready', 'draft', 'new', 'stale'] as $status) {
            $this->assertStringContainsString('.wol-layout-card--' . $status, $css);
        }
        $this->assertDoesNotMatchRegularExpression('/(^|})\s*(body|html|button|input|svg)\s*[{,]/m', $css);
    }

    public function test_leaflet_preview_recalculates_after_hidden_admin_tab_becomes_visible(): void
    {
        $root = dirname(__DIR__, 2);
        $js = file_get_contents($root . '/public/assets/admin/js/window-orientation-lab-house-svg.js');

        $this->assertStringContainsString('new ResizeObserver', $js);
        $this->assertStringContainsString('instance.invalidateSize({pan: false})', $js);
        $this->assertStringContainsString('container.clientWidth <= 0 || container.clientHeight <= 0', $js);
        $this->assertStringContainsString('permanent: true', $js);
    }

    public function test_vertical_house_apartments_drive_a_hover_only_map_preview(): void
    {
        $root = dirname(__DIR__, 2);
        $js = file_get_contents($root . '/public/assets/admin/js/window-orientation-lab-house-svg.js');
        $css = file_get_contents($root . '/public/assets/admin/css/window-orientation-lab-house-svg.css');

        $this->assertStringContainsString('houseOutlineMarkup(root, data)', $js);
        $this->assertStringContainsString('data-wol-house-apartment', $js);
        $this->assertStringContainsString('data-wol-apartment-preview-map', $js);
        $this->assertStringContainsString('data-wol-apartment-preview-summary', $js);
        $this->assertStringContainsString('function bindHouseApartmentPreview', $js);
        $this->assertStringContainsString("addEventListener('pointerenter'", $js);
        $this->assertStringContainsString("addEventListener('pointerleave'", $js);
        $this->assertStringNotContainsString("addEventListener('click', showApartmentPreview", $js);
        $this->assertStringContainsString('wol-house-map-preview__view-cone', $js);
        $this->assertStringContainsString('direction.normal', $js);
        $this->assertStringContainsString('data-apartment-slot', $js);
        $this->assertStringContainsString('const horizontalApartments = floor.preview.apartments.slice().sort', $js);
        $this->assertStringContainsString('data-wol-map-placement-input', $js);
        $this->assertStringContainsString('data-wol-map-placement-reset', $js);
        $this->assertStringContainsString("'wol:house-map-placement:'", $js);
        $this->assertStringContainsString('draggable: true', $js);
        $this->assertStringContainsString("previewMarker.on('dragend'", $js);
        $this->assertStringContainsString("instance.on('zoomend'", $js);
        $this->assertStringContainsString('Math.pow(2, instance.getZoom() - placement.zoom)', $js);
        $this->assertStringContainsString('function houseMapApartmentOrigin', $js);
        $this->assertStringContainsString('sourcePolygon.getBoundingClientRect()', $js);
        $this->assertStringContainsString('function rotatePreviewPoint', $js);
        $this->assertStringContainsString('.wol-root .wol-house-preview', $css);
        $this->assertStringContainsString('.wol-root .wol-house-outline__apartment-unit:hover', $css);
        $this->assertStringContainsString('.wol-root .wol-house-preview__placement', $css);
    }
}
