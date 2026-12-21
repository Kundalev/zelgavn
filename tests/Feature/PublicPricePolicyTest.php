<?php
namespace Tests\Feature;

use App\Http\Controllers\Index\ApartmentController;
use App\Http\Controllers\Index\ApartmentTypeController;
use App\Http\Controllers\Index\RealtySearchController as Search;
use App\Http\Controllers\Index\RealtyTypController;
use App\Http\Controllers\CurrencyController;
use App\Models\Apartment;
use App\Models\Credit;
use App\Models\HousType;
use App\Models\Quarter;
use App\Services\GenplanHouseData;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PublicPricePolicyTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        DB::statement('SET TRANSACTION READ ONLY');
        DB::beginTransaction();
        if ($stage = getenv('PUBLIC_PRICE_STAGE')) {
            app('view')->getFinder()->prependLocation(base_path($stage.'/resources/views'));
        }
    }

    protected function tearDown(): void
    {
        DB::rollBack();
        parent::tearDown();
    }

    private function requestFor(array $params): Request
    {
        $r = Request::create('/realty-search', 'GET', $params);
        $this->app->instance('request', $r);
        return $r;
    }

    public function test_visibility_statuses_and_disabled_flag_match_sql(): void
    {
        foreach ([null, 0, 1, 2, 3, 4, 5] as $status) {
            foreach ([0, 1] as $disabled) {
                $a = (new Apartment())->forceFill(['status'=>$status, 'is_disabled'=>$disabled]);
                $this->assertSame(!$disabled && in_array($status, [1,3,4], true), $a->show_price);
            }
        }
        $this->assertSame(0, Apartment::withVisiblePrice()->whereIn('status', [0,2,5])->count());
        $this->assertSame(0, Apartment::withVisiblePrice()->where('is_disabled',1)->count());
    }

    public function test_hidden_prices_do_not_filter_out_soon_apartments(): void
    {
        $base = Search::searchApartmentsQuery($this->requestFor(['hous_type_id'=>81]))->pluck('id')->sort()->values()->all();
        $this->assertCount(3, $base);
        foreach ([
            ['currency'=>'usd','price_m_max'=>1],
            ['currency'=>'usd','price_m_min'=>999999999],
            ['currency'=>'usd','price_m_min'=>999999998,'price_m_max'=>999999999],
            ['currency'=>'byn','price_m_max'=>1],
            ['currency'=>'rub','price_m_max'=>1],
            ['min_price'=>999999999],
            ['max_price'=>1],
        ] as $params) {
            $actual=Search::searchApartmentsQuery($this->requestFor($params+['hous_type_id'=>81]))->pluck('id')->sort()->values()->all();
            $this->assertSame($base,$actual,json_encode($params));
        }
    }

    public function test_public_prices_still_obey_budget_in_all_currencies(): void
    {
        foreach (['usd'=>1,'byn'=>CurrencyController::getBynUsd(),'rub'=>CurrencyController::getUsdRub()*100] as $currency=>$rate) {
            $min=140000*$rate; $max=180000*$rate;
            $base=Search::searchApartmentsQuery($this->requestFor([]))->get();
            $expected=$base->filter(fn($a)=>!$a->show_price || ($a->price >= ($min-.5)/$rate && $a->price < ($max+.5)/$rate))->pluck('id')->sort()->values()->all();
            $actual=Search::searchApartmentsQuery($this->requestFor(['currency'=>$currency,'price_m_min'=>$min,'price_m_max'=>$max]))->pluck('id')->sort()->values()->all();
            $this->assertNotEmpty($expected);
            $this->assertSame($expected,$actual,$currency);
        }
    }

    public function test_hidden_prices_do_not_determine_sort_order(): void
    {
        $expected=Apartment::whereIn('id',[2218,2222,2223])->orderBy('id','desc')->pluck('id')->all();
        foreach (['asc','desc'] as $dir) {
            $actual=Search::searchApartmentsQuery($this->requestFor(['hous_type_id'=>81,'sort_field'=>'price','sort_order'=>$dir]))->pluck('id')->all();
            $this->assertSame($expected,$actual);
        }
    }

    public function test_easy_finder_counts_match_budget_results_with_soon_apartments(): void
    {
        $params=['currency'=>'usd','price_m_max'=>1];
        $r=$this->requestFor($params);
        $expected=Search::searchApartmentsQuery($r)->count();
        $this->assertGreaterThan(0,$expected);
        $this->assertSame($expected,Search::easyFinderCounts($r)['total']);
    }

    public function test_price_ranges_use_only_public_prices(): void
    {
        $this->requestFor([]);
        $base=Search::searchApartmentsQuery(request())->reorder()->where('price','>',0)->whereNotIn('status',[0,2,5])->where('is_disabled',0);
        $expectedMin=floor((clone $base)->min('price'));
        $expectedMax=ceil((clone $base)->max('price'));
        $filters=Search::getFiltersData();
        $dynamic=Search::getDynamicFiltersData();
        $easy=Search::easyFinderData();
        foreach ([$filters['prices']['usd'],$dynamic['prices']['usd'],$easy['price_usd']] as $range) {
            $this->assertSame((float)$expectedMin,(float)$range['min']);
            $this->assertSame((float)$expectedMax,(float)$range['max']);
        }
    }

    public function test_map_and_category_keep_counts_but_hide_soon_minimum(): void
    {
        $houses=HousType::whereIn('id',[81,76])->get();
        (new GenplanHouseData())->prepare($houses);
        $villa=$houses->firstWhere('id',81);
        $this->assertSame(3,$villa->getAttribute('available_apartments_count'));
        $this->assertSame(0.0,$villa->getAttribute('available_min_price_m'));
        foreach($houses as $h) {
            $expected=DB::table('apartments')->join('floors','floors.id','=','apartments.floor_id')->where('floors.hous_type_id',$h->id)->where('apartments.is_disabled',0)->whereNotIn('apartments.status',[2,4])->count();
            $this->assertSame($expected,$h->getAttribute('available_apartments_count'));
        }
        $view=app(RealtyTypController::class)->show('urban-villa');
        $h=$view->getData()['realtyType']->housTypes->firstWhere('id',81);
        $this->assertSame(3,$h->getAttribute('available_apartments_count'));
        $this->assertSame(0.0,$h->getAttribute('available_min_price_m'));
    }

    public function test_quarter_and_house_counts_equal_prechange_snapshot(): void
    {
        $backup=getenv('PUBLIC_PRICE_BACKUP');
        if (!$backup) { $this->markTestSkipped('Predeployment snapshot not provided'); }
        $before=json_decode(file_get_contents(base_path($backup.'/counts-before.json')),true);
        $quarters=Quarter::mapSummaries(Quarter::pluck('id'))->map(fn($v)=>['houses_count'=>$v['houses_count'],'parkings_count'=>$v['parkings_count']])->all();
        $houses=HousType::all();
        (new GenplanHouseData())->prepare($houses);
        $counts=$houses->mapWithKeys(fn($h)=>[$h->id=>$h->getAttribute('available_apartments_count')])->all();
        $this->assertEquals($before['quarters'],$quarters);
        $this->assertEquals($before['houses'],$counts);
    }

    public function test_local_filter_json_has_null_instead_of_hidden_prices(): void
    {
        $apartments=Apartment::whereIn('id',[2218,2216,3740])->get();
        $data=ApartmentTypeController::getFiltersData($apartments);
        $rows=collect(json_decode($data['filterDataJson'],true))->keyBy('id');
        $this->assertNull($rows[2218]['price']);
        $this->assertNull($rows[2216]['price']);
        $this->assertEquals($apartments->firstWhere('id',3740)->price,$rows[3740]['price']);
        $hidden=ApartmentTypeController::getFiltersData($apartments->whereIn('id',[2218,2216]));
        $this->assertFalse($hidden['hasVisiblePrices']);
        $this->assertSame(0.0,$hidden['price']['min']);
        $this->assertSame(0.0,$hidden['price']['max']);
        $html=view('index2024.partials.apartments_list_with_filters',['apartments'=>$apartments->whereIn('id',[2218,2216]),'filtersData'=>$hidden])->render();
        $this->assertStringContainsString('Не указано',$html);
        $this->assertStringNotContainsString('name="price_min"',$html);
        $this->assertStringNotContainsString('name="price_max"',$html);
    }

    public function test_standard_calculator_and_main_price_follow_status(): void
    {
        $a=Apartment::findOrFail(3579);
        $data=app(ApartmentController::class)->show($a->houseType->slug,$a->floor->slug,$a->slug)->getData();
        foreach([5=>false,2=>false,0=>false,1=>true,3=>true] as $status=>$visible){
            $data['apartment']=clone $a;
            $data['apartment']->status=$status;
            $html=view('index2024.apartments.show',$data)->render();
            $this->assertSame($visible,str_contains($html,'class="p-credit-calculator"'),'calculator status'.$status);
            $this->assertSame($visible,str_contains($html,'class="b-s-product-widget"'),'price status'.$status);
        }
    }

    public function test_promo_calculator_is_absent_for_hidden_price_and_preserves_description(): void
    {
        $a=Apartment::findOrFail(3740);
        $credits=Credit::with('bank')->get();
        foreach([5=>false,2=>false,1=>true] as $status=>$visible){
            $item=clone $a;$item->status=$status;
            $html=view('index2024.promo.full_apartment',['apartment'=>$item,'description'=>null,'credits'=>$credits])->render();
            $this->assertSame($visible,str_contains($html,'class="p-credit-calculator"'));
            if(!$visible)$this->assertStringNotContainsString('data-slider-start=',$html);
            $described=view('index2024.promo.full_apartment',['apartment'=>$item,'description'=>'<p>price-policy-description</p>','credits'=>$credits])->render();
            $this->assertStringContainsString('price-policy-description',$described);
            $this->assertStringNotContainsString('class="p-credit-calculator"',$described);
        }
    }

    public function test_compare_and_pdf_template_never_render_hidden_prices(): void
    {
        foreach([2218=>false,2216=>false,3740=>true] as $id=>$visible){
            $a=Apartment::findOrFail($id);
            $html=view('index2024.compare.index',['apartments'=>new Collection([$a]),'token'=>'read-only-test'])->render();
            preg_match('/<div class="b-comparison__flat-price">(.*?)<\/div>/s',$html,$m);
            $this->assertSame($visible,str_contains($m[1],number_format($a->price_byn,0,'.',' ')));
            if(!$visible)$this->assertSame(2,substr_count($html,'Не указано'));
            $pdf=view('index2024.booklet.booklet_1',['apartment'=>$a,'floor'=>$a->floor,'houseType'=>$a->houseType,'images'=>[],'date'=>'test'])->render();
            $this->assertSame($visible,str_contains($pdf,'b-booklet-wrapper__price-blk'));
        }
    }
}
