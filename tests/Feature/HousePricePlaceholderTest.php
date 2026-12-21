<?php
namespace Tests\Feature;

use App\Http\Controllers\Index\HouseTypController;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class HousePricePlaceholderTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        DB::statement('SET TRANSACTION READ ONLY');
        DB::beginTransaction();
        if ($stage = getenv('HOUSE_PRICE_PLACEHOLDER_STAGE')) {
            app('view')->getFinder()->prependLocation(base_path($stage.'/resources/views'));
        }
    }

    protected function tearDown(): void
    {
        DB::rollBack();
        parent::tearDown();
    }

    private function renderHouse(string $slug): \DOMXPath
    {
        $html = app(HouseTypController::class)->show($slug)->render();
        $dom = new \DOMDocument();
        @$dom->loadHTML('<?xml encoding="UTF-8">'.$html);
        return new \DOMXPath($dom);
    }

    public function test_unpublished_price_keeps_disabled_placeholder_without_search_fields(): void
    {
        $xp = $this->renderHouse('urban-villa-13-15');
        $nodes = $xp->query('//*[@data-house-price-unavailable="true"]');
        $this->assertSame(1, $nodes->length);
        $block = $nodes->item(0);
        $this->assertSame('true', $block->getAttribute('aria-disabled'));
        $labels = $xp->query('.//*[contains(concat(" ", normalize-space(@class), " "), " b-range__text ")]', $block);
        $this->assertSame('0', trim($labels->item(0)->textContent));
        $this->assertSame('Не указано', trim($labels->item(1)->textContent));
        $this->assertSame(0, $xp->query('.//input|.//button|.//*[@tabindex]|.//*[@data-range]|.//*[@data-dropdown]', $block)->length);
        $this->assertSame(0, $xp->query('//*[@name="price_m_min" or @name="price_m_max" or @name="currency"]')->length);
        $this->assertGreaterThan(0, $xp->query('//*[@name="hous_type_id"]')->length);
        $this->assertGreaterThan(0, $xp->query('//*[@name="min_square"]')->length);
    }

    public function test_house_with_public_prices_keeps_working_price_filter(): void
    {
        foreach (['sitihaus-7-9', 'sitihaus-6-12'] as $slug) {
            $xp = $this->renderHouse($slug);
            $this->assertSame(0, $xp->query('//*[@data-house-price-unavailable]')->length);
            $this->assertSame(1, $xp->query('//*[@data-price-range="true"]')->length);
            $this->assertSame(1, $xp->query('//*[@name="price_m_min"]')->length);
            $this->assertSame(1, $xp->query('//*[@name="price_m_max"]')->length);
            $this->assertSame(1, $xp->query('//*[@name="currency"]')->length);
        }
    }
}
