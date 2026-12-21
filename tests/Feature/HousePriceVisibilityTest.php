<?php
namespace Tests\Feature;

use App\Http\Controllers\Index\HouseTypController;
use App\Models\Apartment;
use App\Models\Floor;
use App\Models\HousType;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class HousePriceVisibilityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        DB::statement('SET TRANSACTION READ ONLY');
        DB::beginTransaction();
    }

    protected function tearDown(): void
    {
        DB::rollBack();
        parent::tearDown();
    }

    private function search(array $attributes): array
    {
        $house = new HousType();
        $house->id = 0;
        $house->setRelation('apartments', new Collection(array_map(fn ($a) => (new Apartment())->forceFill($a + [
            'rooms' => 2, 'square_value' => 60, 'is_disabled' => 0,
        ]), $attributes)));
        return HouseTypController::getSearchData($house);
    }

    public function test_filter_prices_exclude_soon_sold_unset_disabled_and_zero_prices(): void
    {
        $data = $this->search([
            ['status' => 5, 'price' => 900000],
            ['status' => 2, 'price' => 100],
            ['status' => 0, 'price' => 50],
            ['status' => 1, 'price' => 1, 'is_disabled' => 1],
            ['status' => 1, 'price' => 0],
            ['status' => 1, 'price' => 200000],
            ['status' => 3, 'price' => 180000],
        ]);
        $this->assertSame(180000, $data['prices']['usd']['min']);
        $this->assertSame(200000, $data['prices']['usd']['max']);
        $this->assertTrue($data['hasVisiblePrices']);
        $this->assertSame([2], $data['rooms']);
        $this->assertSame(60.0, $data['minSquare']);
    }

    public function test_house_with_only_nonpublic_prices_has_no_price_filter(): void
    {
        $data = $this->search([
            ['status' => 5, 'price' => 300000],
            ['status' => 2, 'price' => 100000],
        ]);
        $this->assertSame(0, $data['prices']['usd']['min']);
        $this->assertSame(0, $data['prices']['usd']['max']);
        $this->assertArrayHasKey('hasVisiblePrices', $data);
        $this->assertFalse($data['hasVisiblePrices']);
        $this->assertSame([2], $data['rooms']);
    }

    public function test_all_existing_floor_price_accessors_respect_visible_statuses(): void
    {
        $floors = Floor::whereHas('apartmentsAll', fn ($q) => $q->where('status', 5))->with('apartmentsAll')->get();
        $this->assertNotEmpty($floors);
        foreach ($floors as $floor) {
            if ((int) $floor->hous_type_id === 26) continue;
            $expected = $floor->apartmentsAll->filter(fn ($a) => !$a->is_disabled
                && in_array((int) $a->status, [1, 3], true) && $a->price_m > 0)->min('price_m');
            foreach (['apartmentsMinPriceM', 'apartmentsSellingMinPriceM'] as $name) {
                $actual = $floor->$name;
                $this->assertSame($expected === null ? null : (float) $expected,
                    $actual === null ? null : (float) $actual, 'Floor '.$floor->id.' '.$name);
            }
        }
    }

    public function test_urban_villa_has_no_public_price_but_remains_browsable(): void
    {
        $house = HousType::where('slug', 'urban-villa-13-15')->with('apartments', 'floors')->firstOrFail();
        $this->assertNotEmpty($house->apartments->where('status', 5));
        $data = HouseTypController::getSearchData($house);
        $this->assertArrayHasKey('hasVisiblePrices', $data);
        $this->assertFalse($data['hasVisiblePrices']);
        $this->assertSame(0, $data['prices']['usd']['max']);
        $floor = $house->floors->firstWhere('floor_number', 1);
        $this->assertNotSame('', $floor->getApartmentsTooltipStr());
        $this->assertNull($floor->apartmentsMinPriceM);
        $this->assertNotSame('#', $floor->href);
    }
}
