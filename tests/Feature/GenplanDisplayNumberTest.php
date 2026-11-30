<?php
namespace Tests\Feature;

use App\Models\MapPoint;
use App\Models\HousType;
use App\Models\Infrastructure;
use App\Models\InfrastructureGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class GenplanDisplayNumberTest extends TestCase
{
    public function createApplication()
    {
        $app = parent::createApplication();
        if ($stage = getenv('GENPLAN_TEST_STAGE')) {
            $app->make('view')->getFinder()->prependLocation($stage . '/resources/views');
            $app->make('view')->getFinder()->flush();
        }
        return $app;
    }

    private function point(string $type): MapPoint
    {
        $point = MapPoint::where('objectable_type', $type)->whereHas('objectable')->firstOrFail();
        if ($type === HousType::class) {
            app(\App\Services\GenplanHouseData::class)->prepare(new \Illuminate\Database\Eloquent\Collection([$point->objectable]));
        }
        return $point;
    }

    public function test_house_number_overrides_existing_number_without_moving_point(): void
    {
        $point = $this->point(HousType::class);
        $before = $point->getPointData('genplan');
        $point->display_number = '7.10';
        $after = $point->getPointData('genplan');
        $this->assertStringContainsString('b-genplan-house-marker__number\'>7.10</span>', $after['html']);
        $this->assertSame($before['coordinates'], $after['coordinates']);
    }

    public function test_infrastructure_can_show_a_number(): void
    {
        $point = $this->point(Infrastructure::class);
        $point->display_number = '14.2';
        $html = $point->getPointData('genplan')['html'];
        $this->assertStringContainsString('b-genplan-house-marker__number\'>14.2</span>', $html);
        $this->assertStringNotContainsString('<img ', $html);
    }

    public function test_group_can_show_a_number_instead_of_count(): void
    {
        $point = $this->point(InfrastructureGroup::class);
        $point->display_number = '0';
        $html = $point->getPointData('genplan')['html'];
        $this->assertStringContainsString('b-genplan-house-marker__number\'>0</span>', $html);
        $this->assertStringContainsString('data-group=', $html);
    }

    public function test_unset_or_cleared_numbers_preserve_old_output(): void
    {
        foreach ([HousType::class, Infrastructure::class, InfrastructureGroup::class] as $type) {
            $point = $this->point($type);
            $before = $point->getPointData('genplan');
            $point->display_number = '7.10';
            $point->display_number = '';
            $this->assertSame($before, $point->getPointData('genplan'));
        }
    }

    public function test_other_map_contexts_are_not_changed(): void
    {
        foreach ([HousType::class, Infrastructure::class, InfrastructureGroup::class] as $type) {
            $point = $this->point($type);
            foreach ([null, 'realty-type', 'infrastructure'] as $context) {
                $point->display_number = null;
                $before = $point->getPointData($context);
                $point->display_number = '7.10';
                $this->assertSame($before, $point->getPointData($context));
            }
        }
    }

    public function test_number_normalization_keeps_zero_and_trailing_zeroes(): void
    {
        $point = new MapPoint();
        $point->display_number = ' 7.10 ';
        $this->assertSame('7.10', $point->display_number);
        $point->display_number = '0';
        $this->assertSame('0', $point->display_number);
        $point->display_number = ' ';
        $this->assertNull($point->display_number);
    }

    public function test_number_round_trip_uses_nullable_text_not_float(): void
    {
        DB::statement('CREATE TEMPORARY TABLE zg_genplan_display_number_test (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, display_number VARCHAR(32) NULL, created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL)');
        try {
            $point = new MapPoint();
            $point->setTable('zg_genplan_display_number_test');
            $point->display_number = '7.10';
            $point->save();
            $this->assertSame('7.10', $point->fresh()->display_number);
            $point->display_number = '';
            $point->save();
            $this->assertNull($point->fresh()->display_number);
        } finally {
            DB::statement('DROP TEMPORARY TABLE zg_genplan_display_number_test');
        }
    }

    public function test_admin_has_fields_for_existing_points_and_all_new_row_types(): void
    {
        $view = (new \App\Http\Controllers\Admin\MapController())->indexObjects();
        $data = $view->getData();
        $path = app('view')->getFinder()->find('admin.map.objects');
        $source = file_get_contents($path);
        $source = preg_replace('/^@extends[^\r\n]*\r?\n/', '', $source);
        $source = str_replace(["@section('content')", '@endsection'], '', $source);
        $html = \Illuminate\Support\Facades\Blade::render($source, $data);
        $dom = new \DOMDocument();
        @$dom->loadHTML('<?xml encoding="UTF-8">' . $html);
        $xpath = new \DOMXPath($dom);
        $inputs = $xpath->query('//input[contains(@name,"[display_number]")]');
        $this->assertSame($data['points']->count() + 3, $inputs->length);
        foreach (['group', 'infrastructure', 'house'] as $type) {
            $this->assertSame(1, $xpath->query('//template[@data-type="'.$type.'"]//input[contains(@name,"[display_number]")]')->length);
        }
    }

    public function test_multiple_segments_are_accepted_without_writing_business_data(): void
    {
        Request::macro('validate', function ($rules) {
            return Validator::make($this->all(), $rules)->validate();
        });
        DB::shouldReceive('transaction')->times(3)->andReturn(null);
        foreach (['1.41.1', '7.1.2', '01.041.001'] as $number) {
            $request = Request::create('/admin/map/objects', 'POST', ['points' => [[
                'type' => 'HousType', 'item_id' => '1',
                'coordinates' => '{"lat":84,"lng":-160}',
                'coordinates_real' => '{"x":10,"y":20}',
                'display_number' => $number,
            ]]]);
            $this->app->instance('request', $request);
            $response = (new \App\Http\Controllers\Admin\MapController())->storeObjects();
            $this->assertSame(200, $response->getStatusCode());
            $this->assertSame('Сохранено', $response->getData(true)['message']);
        }
    }

    public function test_invalid_numbers_are_rejected_before_any_database_write(): void
    {
        Request::macro('validate', function ($rules) {
            return Validator::make($this->all(), $rules)->validate();
        });
        DB::shouldReceive('transaction')->never();
        foreach (['7,12', 'abc', '7..2', '.1', '1.', '-1', '<b>7</b>', str_repeat('1', 33)] as $number) {
            $request = Request::create('/admin/map/objects', 'POST', ['points' => [[
                'type' => 'HousType', 'item_id' => '1',
                'coordinates' => '{"lat":84,"lng":-160}',
                'coordinates_real' => '{"x":10,"y":20}',
                'display_number' => $number,
            ]]]);
            $this->app->instance('request', $request);
            try {
                (new \App\Http\Controllers\Admin\MapController())->storeObjects();
                $this->fail('Invalid number accepted');
            } catch (ValidationException $e) {
                $this->assertArrayHasKey('points.0.display_number', $e->errors());
            }
        }
    }
}
