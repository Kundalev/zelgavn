<?php
namespace Tests\Feature;

use App\Http\Controllers\Index\ApartmentController;
use App\Models\Apartment;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PremiumApartmentPriceVisibilityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        DB::statement('SET TRANSACTION READ ONLY');
        DB::beginTransaction();
        if ($stage = getenv('PREMIUM_PRICE_STAGE')) {
            app('view')->getFinder()->prependLocation(base_path($stage.'/resources/views'));
        }
    }

    protected function tearDown(): void
    {
        DB::rollBack();
        parent::tearDown();
    }

    public function test_both_premium_price_panels_follow_common_status_policy(): void
    {
        $a = Apartment::findOrFail(2218);
        $view = app(ApartmentController::class)->premium_show($a->houseType->slug, $a->floor->slug, $a->slug);
        $data = $view->getData();
        foreach ([0 => false, 1 => true, 2 => false, 3 => true, 5 => false] as $status => $visible) {
            $data['apartment'] = clone $a;
            $data['apartment']->status = $status;
            $html = view('index2024.apartments.premium_show', $data)->render();
            $dom = new \DOMDocument();
            @$dom->loadHTML('<?xml encoding="UTF-8">'.$html);
            $xp = new \DOMXPath($dom);
            foreach (['b-price-wrap__price-base', 'b-tab-content__price-full', 'b-notation-text'] as $class) {
                $count = $xp->query('//*[contains(concat(" ", normalize-space(@class), " "), " '.$class.' ")]')->length;
                $this->assertSame($visible, $count > 0, 'Status '.$status.' / '.$class);
            }
            $this->assertStringContainsString('Форма консультации (премиум квартира)', $html);
            $this->assertStringContainsString('Скачать PDF буклет', $html);
            $this->assertStringContainsString('Условия покупки', $html);
            $this->assertStringContainsString($data['apartment']->statusData()->title, $html);
        }
    }

    public function test_all_current_soon_urban_villa_apartments_have_hidden_prices(): void
    {
        foreach ([2218, 2222, 2223] as $id) {
            $a = Apartment::findOrFail($id);
            $this->assertSame(5, (int) $a->status);
            $html = app(ApartmentController::class)->premium_show($a->houseType->slug, $a->floor->slug, $a->slug)->render();
            $this->assertStringNotContainsString('b-price-wrap__price-base', $html);
            $this->assertStringNotContainsString('b-tab-content__price-full', $html);
            $this->assertStringNotContainsString('b-custom-widget__price-wrap', $html);
        }
    }
}
