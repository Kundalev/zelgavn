<?php
namespace Tests\Feature;

use App\Models\HousType;
use App\Services\GenplanHouseData;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class GenplanHouseDataTest extends TestCase
{
    private ?string $originalConnection = null;

    protected function setUp(): void
    {
        if (getenv('GENPLAN_SQL_FIXTURE_TEST') !== '1') {
            $this->markTestSkipped('Opt-in isolated MySQL temporary-table fixtures.');
        }
        parent::setUp();
        $this->originalConnection = DB::getDefaultConnection();
        config(['database.connections.genplan_sql_fixture' => config('database.connections.'.$this->originalConnection)]);
        DB::setDefaultConnection('genplan_sql_fixture');
        $db = DB::connection();
        $db->statement('CREATE TEMPORARY TABLE floors (id bigint primary key, hous_type_id bigint) ENGINE=InnoDB');
        $db->statement('CREATE TEMPORARY TABLE apartments (id bigint primary key, floor_id bigint, is_disabled int, status int null, price_m decimal(14,2) null) ENGINE=InnoDB');
        $db->table('floors')->insert([
            ['id'=>101, 'hous_type_id'=>-91001], ['id'=>102, 'hous_type_id'=>-91001],
            ['id'=>103, 'hous_type_id'=>-91002], ['id'=>104, 'hous_type_id'=>26],
        ]);
        foreach ([
            [1,101,0,0,2000], [2,101,0,1,1500], [3,101,0,2,500],
            [4,102,0,4,400], [5,102,1,0,300], [6,102,0,0,0],
            [7,102,0,0,null], [8,102,0,null,600], [9,999,0,0,100],
            [10,103,0,0,9999999], [11,104,0,0,750],
        ] as $row) {
            $db->table('apartments')->insert(array_combine(['id','floor_id','is_disabled','status','price_m'], $row));
        }
    }

    protected function tearDown(): void
    {
        if ($this->originalConnection !== null) {
            DB::purge('genplan_sql_fixture');
            DB::setDefaultConnection($this->originalConnection);
        }
        parent::tearDown();
    }

    public function test_batched_data_preserves_eligibility_empty_prices_special_house_and_duplicates(): void
    {
        $houses = new Collection(array_map(fn ($id) => new HousType(['id'=>$id]), [-91001,-91002,26,-91003,-91001]));
        app(GenplanHouseData::class)->prepare($houses);
        $this->assertSame([4,1,1,0,4], $houses->pluck('available_apartments_count')->all());
        $this->assertSame([1500.0,0.0,0,0.0,1500.0], $houses->pluck('available_min_price_m')->all());
        $this->assertSame([true,true,true,true,true], $houses->pluck('genplan_data_preloaded')->all());
    }

    public function test_sql_count_does_not_grow_with_the_number_of_houses(): void
    {
        $houses = new Collection(array_map(fn ($id) => new HousType(['id'=>$id]), range(-92000,-91901)));
        DB::enableQueryLog();
        app(GenplanHouseData::class)->prepare($houses);
        $count = count(DB::getQueryLog());
        DB::disableQueryLog();
        $this->assertLessThanOrEqual(6, $count);
        $this->assertSame(array_fill(0,100,0), $houses->pluck('available_apartments_count')->all());
    }

    public function test_empty_input_does_not_query_the_database(): void
    {
        DB::enableQueryLog();
        app(GenplanHouseData::class)->prepare(new Collection());
        $count = count(DB::getQueryLog());
        DB::disableQueryLog();
        $this->assertSame(0, $count);
    }
}
