<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\FloorController;
use App\Http\Controllers\ExportCRM\Controller as CrmController;
use App\Models\Apartment;
use App\Models\Floor;
use App\Models\HousType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class HousingDeletionAndCrmLookupTest extends TestCase
{
    private string $originalConnection;

    protected function setUp(): void
    {
        parent::setUp();
        $this->originalConnection = DB::getDefaultConnection();
        config(['database.connections.housing_isolated_test' => config('database.connections.'.$this->originalConnection)]);
        DB::setDefaultConnection('housing_isolated_test');
        $connection = DB::connection();
        $definitions = [
            'floors' => 'id bigint primary key, hous_type_id bigint, title varchar(255), slug varchar(255), floor_number int, entrance_number int, created_at timestamp null, updated_at timestamp null',
            'apartments' => 'id bigint primary key, floor_id bigint, title varchar(255), slug varchar(255), ecrm_api_id varchar(100), status int default 0, is_disabled int default 0, square_value decimal(12,2), price decimal(14,2) default 0, price_promo decimal(14,2) null, price_m decimal(14,2) null, furnished int default 0, rooms int default 1, ecrm_updated_at timestamp null, created_at timestamp null, updated_at timestamp null',
            'apartment_apartment_type' => 'apartment_id bigint, apartment_type_id bigint',
            'apartment_apartment_extra' => 'apartment_id bigint, apartment_extra_id bigint',
            'apartment_apartment_decoration' => 'apartment_id bigint, apartment_decoration_id bigint',
            'apartment_finishing' => 'apartment_id bigint, finishing_id bigint',
            'apartment_purchase_term' => 'apartment_id bigint, purchase_term_id bigint',
            'custom_attributes' => 'id bigint primary key, attributable_type varchar(255), attributable_id bigint, data text null',
            'seo_tags' => 'id bigint primary key, seotagsable_type varchar(255), seotagsable_id bigint, title varchar(255) null',
            'images' => 'id bigint primary key, imageable_type varchar(255), imageable_id bigint',
            'files' => 'id bigint primary key, fileable_type varchar(255), fileable_id bigint',
            'components' => 'id bigint primary key, componentable_type varchar(255), componentable_id bigint',
            'map_points' => 'id bigint primary key, objectable_type varchar(255), objectable_id bigint',
            'gen_plan_scheme_types' => 'id bigint primary key, genplanschemeable_type varchar(255), genplanschemeable_id bigint',
            'window_orientation_floor_configs' => 'id bigint primary key, floor_id bigint',
            'window_orientation_results' => 'id bigint primary key, apartment_id bigint, floor_config_id bigint',
            'window_orientation_wall_marks' => 'id bigint primary key, apartment_id bigint, floor_config_id bigint',
            'promo_pages' => 'id bigint primary key, apartment_2_room bigint null, apartment_3_room bigint null, apartment_4_room bigint null, apartment_townhouse bigint null',
        ];
        foreach ($definitions as $table => $definition) {
            // Temporary tables shadow production names only on this dedicated connection.
            $connection->statement('CREATE TEMPORARY TABLE '.$table.' ('.$definition.') ENGINE=InnoDB');
            $this->assertSame(0, $connection->table($table)->count());
        }
    }

    protected function tearDown(): void
    {
        DB::purge('housing_isolated_test');
        DB::setDefaultConnection($this->originalConnection);
        parent::tearDown();
    }

    public function test_pull_sync_ignores_an_older_orphan_with_the_same_crm_id(): void
    {
        $this->floor(20, 100);
        $this->apartment(10, 999, 'same-guid');
        $this->apartment(11, 20, 'same-guid');
        CrmController::updateOrCreateApartment(new HousType(['id' => 100]), 'same-guid', $this->crmData());
        $this->assertSame(0, (int) DB::table('apartments')->where('id', 10)->value('status'));
        $this->assertSame(1, (int) DB::table('apartments')->where('id', 11)->value('status'));
        $this->assertEquals(92718.86, DB::table('apartments')->where('id', 11)->value('price'));
    }

    public function test_pull_sync_selects_the_apartment_in_the_requested_house(): void
    {
        $this->floor(19, 200);
        $this->floor(20, 100);
        $this->apartment(10, 19, 'same-guid');
        $this->apartment(11, 20, 'same-guid');
        CrmController::updateOrCreateApartment(new HousType(['id' => 100]), 'same-guid', $this->crmData());
        $this->assertSame(0, (int) DB::table('apartments')->where('id', 10)->value('status'));
        $this->assertSame(1, (int) DB::table('apartments')->where('id', 11)->value('status'));
    }

    public function test_webhook_ignores_an_orphan_and_updates_the_existing_apartment(): void
    {
        $this->floor(20, 100);
        $this->apartment(10, 999, 'same-guid');
        $this->apartment(11, 20, 'same-guid');
        $this->assertTrue(CrmController::updateApartmentStatusByCode('same-guid', 8));
        $this->assertSame(0, (int) DB::table('apartments')->where('id', 10)->value('status'));
        $this->assertSame(3, (int) DB::table('apartments')->where('id', 11)->value('status'));
    }

    public function test_pull_sync_does_not_update_an_orphan_when_no_current_apartment_exists(): void
    {
        $this->apartment(10, 999, 'same-guid');
        $this->assertFalse(CrmController::updateOrCreateApartment(new HousType(['id' => 100]), 'same-guid', $this->crmData()));
        $this->assertSame(0, (int) DB::table('apartments')->where('id', 10)->value('status'));
    }

    public function test_webhook_does_not_update_an_orphan_when_no_current_apartment_exists(): void
    {
        $this->apartment(10, 999, 'same-guid');
        $this->assertFalse(CrmController::updateApartmentStatusByCode('same-guid', 8));
        $this->assertSame(0, (int) DB::table('apartments')->where('id', 10)->value('status'));
    }

    public function test_admin_floor_deletion_removes_all_its_apartments_and_links_only(): void
    {
        $this->floor(20, 100);
        $this->floor(21, 100);
        $this->apartment(10, 20, 'target-one');
        $this->apartment(11, 20, 'target-disabled', 1);
        $this->apartment(12, 21, 'neighbor');
        foreach ([10, 11, 12] as $id) {
            DB::table('apartment_purchase_term')->insert(['apartment_id' => $id, 'purchase_term_id' => 7]);
            DB::table('apartment_apartment_extra')->insert(['apartment_id' => $id, 'apartment_extra_id' => 8]);
            DB::table('custom_attributes')->insert(['id' => $id, 'attributable_type' => Apartment::class, 'attributable_id' => $id]);
            DB::table('seo_tags')->insert(['id' => $id, 'seotagsable_type' => Apartment::class, 'seotagsable_id' => $id]);
            DB::table('window_orientation_results')->insert(['id' => $id, 'apartment_id' => $id, 'floor_config_id' => $id]);
        }
        DB::table('images')->insert(['id' => 50, 'imageable_type' => Apartment::class, 'imageable_id' => 10]);
        DB::table('custom_attributes')->insert(['id' => 50, 'attributable_type' => \App\Models\Image\Image::class, 'attributable_id' => 50]);
        DB::table('seo_tags')->insert(['id' => 20, 'seotagsable_type' => Floor::class, 'seotagsable_id' => 20]);
        DB::table('window_orientation_floor_configs')->insert(['id' => 70, 'floor_id' => 20]);
        DB::table('promo_pages')->insert(['id' => 1, 'apartment_2_room' => 10, 'apartment_3_room' => 12]);

        (new FloorController())->delete($this->ajaxRequest(), 100, 20);

        $this->assertSame([21], DB::table('floors')->pluck('id')->all());
        $this->assertSame([12], DB::table('apartments')->pluck('id')->all());
        foreach (['apartment_purchase_term', 'apartment_apartment_extra', 'window_orientation_results'] as $table) {
            $this->assertSame([12], DB::table($table)->pluck('apartment_id')->all(), $table);
        }
        $this->assertSame([12], DB::table('custom_attributes')->pluck('attributable_id')->all());
        $this->assertSame([12], DB::table('seo_tags')->pluck('seotagsable_id')->all());
        $this->assertSame(0, DB::table('images')->count());
        $this->assertSame(0, DB::table('window_orientation_floor_configs')->count());
        $this->assertNull(DB::table('promo_pages')->value('apartment_2_room'));
        $this->assertSame(12, DB::table('promo_pages')->value('apartment_3_room'));
    }

    public function test_admin_floor_deletion_rejects_a_different_house(): void
    {
        $this->floor(20, 100);
        $this->apartment(10, 20, 'target');
        (new FloorController())->delete($this->ajaxRequest(), 200, 20);
        $this->assertSame(1, DB::table('floors')->count());
        $this->assertSame(1, DB::table('apartments')->count());
    }

    public function test_floor_deletion_rolls_back_everything_if_an_apartment_cannot_be_deleted(): void
    {
        $this->floor(20, 100);
        $this->apartment(10, 20, 'first');
        $this->apartment(11, 20, 'second');
        DB::table('apartment_purchase_term')->insert(['apartment_id' => 10, 'purchase_term_id' => 7]);
        $original = Apartment::getEventDispatcher();
        $dispatcher = clone $original;
        Apartment::setEventDispatcher($dispatcher);
        $dispatcher->listen('eloquent.deleting: '.Apartment::class, function ($apartment) {
            if ($apartment->id === 11) {
                throw new \RuntimeException('Test refusal');
            }
        });
        $error = null;
        try {
            (new FloorController())->delete($this->ajaxRequest(), 100, 20);
        } catch (\RuntimeException $exception) {
            $error = $exception->getMessage();
        } finally {
            Apartment::setEventDispatcher($original);
        }
        $this->assertSame('Test refusal', $error);
        $this->assertSame(1, DB::table('floors')->count());
        $this->assertSame([10, 11], DB::table('apartments')->orderBy('id')->pluck('id')->all());
        $this->assertSame(1, DB::table('apartment_purchase_term')->count());
    }

    private function floor(int $id, int $house): void
    {
        DB::table('floors')->insert(['id' => $id, 'hous_type_id' => $house, 'title' => 'Floor', 'slug' => 'floor-'.$id]);
    }

    private function apartment(int $id, int $floor, string $guid, int $disabled = 0): void
    {
        DB::table('apartments')->insert(['id' => $id, 'floor_id' => $floor, 'ecrm_api_id' => $guid, 'title' => 'Apartment', 'slug' => 'apartment-'.$id, 'is_disabled' => $disabled]);
    }

    private function crmData(): object
    {
        return (object) ['statuscode' => (object) ['#text' => '4'], 'tisa_spacebti' => (object) ['#text' => '35.62'], 'tisa_price' => (object) ['#text' => '92718.86']];
    }

    private function ajaxRequest(): Request
    {
        return Request::create('/admin/test-floor-delete', 'POST', [], [], [], ['HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest']);
    }
}
