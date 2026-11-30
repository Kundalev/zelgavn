<?php

namespace Tests\Feature;

use App\Models\Apartment;
use App\Models\Quarter;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MapQuarterSummaryTest extends TestCase
{
    public function test_map_image_is_declared_in_images_config(): void
    {
        $config = (new Quarter())->imagesConfig();

        $this->assertArrayHasKey('map', $config);
        $this->assertSame(140, $config['map']['preview']['width']);
        $this->assertSame(205, $config['map']['preview']['height']);
    }

    public function test_map_image_relation_filters_only_map_type(): void
    {
        $quarter = Quarter::query()->firstOrFail();

        $relation = $quarter->mapImage();
        $this->assertInstanceOf(
            \Illuminate\Database\Eloquent\Relations\MorphOne::class,
            $relation
        );

        $query = $relation->getQuery();
        $this->assertStringContainsString('type', $query->toSql());
        $this->assertContains('map', $query->getBindings());
    }

    public function test_geojson_properties_contain_image_url(): void
    {
        $controller = new \App\Http\Controllers\Index\MapController();
        $features = $this->invokeIndex($controller);

        $this->assertNotEmpty($features);
        foreach ($features as $feature) {
            $this->assertArrayHasKey('image_url', $feature['properties']);
            $this->assertTrue(
                $feature['properties']['image_url'] === null
                || is_string($feature['properties']['image_url']),
                'image_url должен быть строкой или null.'
            );
        }
    }

    public function test_image_url_is_null_when_quarter_has_no_map_image(): void
    {
        $quarter = Quarter::active()->whereNotNull('polygon_json')
            ->whereDoesntHave('mapImage')
            ->first();

        if (!$quarter) {
            $this->markTestSkipped('У всех кварталов загружена картинка для карты.');
        }

        $quarter->load('mapImage');

        $this->assertNull(optional($quarter->mapImage)->getUrl('preview', $quarter));
    }

    public function test_map_image_url_is_exposed_to_frontend_payload(): void
    {
        $quarter = Quarter::active()->whereNotNull('polygon_json')->firstOrFail();
        $image = $quarter->images()->create([
            'type' => 'map',
            'path' => 'images/quarter/test/'.uniqid().'.jpg',
            'is_main' => 1,
        ]);

        try {
            $controller = new \App\Http\Controllers\Index\MapController();
            $features = $this->invokeIndex($controller);

            $url = null;
            foreach ($features as $feature) {
                if (($feature['properties']['id'] ?? null) == $quarter->id) {
                    $url = $feature['properties']['image_url'];
                }
            }

            $this->assertIsString($url);
            $this->assertStringStartsWith(config('images.url'), $url);
            $this->assertStringContainsString('width:140', $url);
            $this->assertStringContainsString('height:205', $url);
        } finally {
            $image->delete();
        }
    }

    public function test_admin_form_component_renders_single_map_image_field(): void
    {
        $quarter = Quarter::query()->firstOrFail();

        \Illuminate\Support\Facades\View::share('errors', new \Illuminate\Support\ViewErrorBag);

        $html = \Illuminate\Support\Facades\Blade::render(
            '@include("admin.partials.form.components.images", ["name"=>"images","value"=>collect([$quarter->mapImage])->filter(),"multiple"=>false,"type"=>"map","customAttributes"=>null,"labelName"=>"Изображение квартала для карты","wrapped"=>true], ["quarter"=>$quarter])',
            compact('quarter')
        );

        $this->assertStringContainsString('name="images[map][present]"', $html);
        $this->assertStringContainsString('data-images-type="map"', $html);
        $this->assertStringContainsString('class="custom-file-input js-images__input"', $html);
        $this->assertStringNotContainsString('multiple="multiple"', $html);
        $this->assertStringContainsString('images[map][values][0][path]', $html);
    }

    public function test_summary_matches_selling_apartments_of_quarter(): void
    {
        $quarter = $this->quarterWithSellingApartments();
        $this->assertNotNull($quarter, 'В базе нет квартала с квартирами в продаже.');

        $expected = $this->expected($quarter->id);

        $summary = Quarter::mapSummaries([$quarter->id])->get($quarter->id);

        $this->assertSame($expected['min_price'], $summary['min_price']);
        $this->assertSame($expected['price_label'], $summary['price_label']);
        $this->assertSame($expected['houses_count'], $summary['houses_count']);
        $this->assertSame($expected['parkings_count'], $summary['parkings_count']);
    }

    public function test_quarter_with_only_apartment_less_houses_gets_individual_project_label(): void
    {
        $quarter = $this->quarterWithOnlyApartmentLessHouses();
        if (!$quarter) {
            $this->markTestSkipped('Нет квартала, состоящего только из домов без квартир.');
        }

        $summary = Quarter::mapSummaries([$quarter->id])->get($quarter->id);

        $this->assertGreaterThan(0, $summary['houses_count']);
        $this->assertNull($summary['min_price']);
        $this->assertSame('Индивидуальный проект', $summary['price_label']);
        $this->assertSame(
            $summary['houses_count'],
            $this->noApartmentsHousesCount($quarter->id)
        );
    }

    public function test_numeric_price_wins_over_individual_project_label(): void
    {
        $quarterId = null;

        foreach ($this->noApartmentsHousesQuery()->pluck('quarter_id') as $candidate) {
            if ($this->apartmentsBaseQuery()
                ->where('hous_type_quarter.quarter_id', $candidate)
                ->whereNotIn('hous_types.id', $this->parkingHouseIds())
                ->whereNotIn('apartments.status', [2, 4])
                ->where('apartments.price', '>', 0)
                ->exists()) {
                $quarterId = $candidate;
                break;
            }
        }

        if ($quarterId === null) {
            $this->markTestSkipped('Нет квартала одновременно с квартирами и домами без квартир.');
        }

        $summary = Quarter::mapSummaries([$quarterId])->get($quarterId);

        $this->assertIsFloat($summary['min_price']);
        $this->assertGreaterThan(0, $summary['min_price']);
        $this->assertNull($summary['price_label']);
    }

    public function test_zero_priced_apartments_do_not_trigger_individual_project_label(): void
    {
        $quarter = $this->quarterWithSellingApartments();

        $summary = Quarter::mapSummaries([$quarter->id])->get($quarter->id);

        if ($summary['min_price'] !== null) {
            $this->markTestSkipped('У всех квартир в продаже указана цена.');
        }

        $this->assertSame(0, $this->noApartmentsHousesCount($quarter->id));
        $this->assertNull($summary['price_label']);
    }

    public function test_parking_houses_are_never_counted_as_houses(): void
    {
        $quarterId = DB::table('hous_type_quarter')
            ->whereIn('hous_type_id', $this->parkingHouseIds())
            ->value('quarter_id');

        $this->assertNotNull($quarterId, 'В базе нет паркинга, привязанного к кварталу.');

        $expected = $this->expected($quarterId);
        $summary = Quarter::mapSummaries([$quarterId])->get($quarterId);

        $this->assertSame($expected['houses_count'], $summary['houses_count']);
        $this->assertSame($expected['parkings_count'], $summary['parkings_count']);

        $this->assertFalse(
            $this->noApartmentsRealtyTypeIds()->pluck('id')->contains(16),
            'Паркинги не должны попадать в число домов без квартир.'
        );

        $linkedHouses = DB::table('hous_type_quarter')
            ->where('quarter_id', $quarterId)
            ->distinct()
            ->count('hous_type_id');

        $this->assertLessThanOrEqual(
            $linkedHouses,
            $summary['houses_count'],
            'Счётчик домов не может превышать число привязанных к кварталу домов.'
        );
        $this->assertLessThan(
            $linkedHouses,
            $summary['houses_count'] + $summary['parkings_count'],
            'Паркинги должны учитываться отдельным счётчиком, а не попадать в houses_count.'
        );
    }

    private function quarterWithOnlyApartmentLessHouses(): ?Quarter
    {
        $noApartments = $this->noApartmentsHousesQuery()->pluck('quarter_id');

        foreach ($noApartments as $quarterId) {
            if ($this->apartmentsBaseQuery()
                ->where('hous_type_quarter.quarter_id', $quarterId)
                ->whereNotIn('hous_types.id', $this->parkingHouseIds())
                ->exists()) {
                continue;
            }

            return Quarter::find($quarterId);
        }

        return null;
    }

    private function noApartmentsHousesCount(int $quarterId): int
    {
        $row = $this->noApartmentsHousesQuery()
            ->where('hous_type_quarter.quarter_id', $quarterId)
            ->get()
            ->first();

        return $row ? (int) $row->houses_count : 0;
    }

    public function test_summary_is_keyed_by_every_requested_quarter(): void
    {
        $quarters = Quarter::active()->whereNotNull('polygon_json')->get();
        $this->assertNotEmpty($quarters);

        $summaries = Quarter::mapSummaries($quarters->pluck('id'));

        $this->assertCount($quarters->count(), $summaries);
        foreach ($quarters as $quarter) {
            $summary = $summaries->get($quarter->id);
            $this->assertIsArray($summary);
            $this->assertSame(
                ['min_price', 'price_label', 'houses_count', 'parkings_count'],
                array_keys($summary)
            );

            $expected = $this->expected($quarter->id);
            $this->assertSame($expected['min_price'], $summary['min_price']);
            $this->assertSame($expected['houses_count'], $summary['houses_count']);
            $this->assertSame($expected['parkings_count'], $summary['parkings_count']);
        }
    }

    public function test_quarter_without_houses_has_zero_summary(): void
    {
        $empty = collect($this->quartersWithSummary())
            ->first(fn ($summary) => $summary['houses_count'] === 0 && $summary['parkings_count'] === 0);

        if ($empty === null) {
            $this->markTestSkipped('В базе нет квартала без домов.');
        }

        $quarterId = array_key_first($empty);
        $summary = Quarter::mapSummaries([$quarterId])->get($quarterId);

        $this->assertSame(
            ['min_price' => null, 'price_label' => null, 'houses_count' => 0, 'parkings_count' => 0],
            $summary
        );
    }

    private function quartersWithSummary(): array
    {
        return Quarter::mapSummaries(
            Quarter::active()->whereNotNull('polygon_json')->pluck('id')
        )->all();
    }

    public function test_individual_house_count_matches_separate_map_markers_not_project_cards(): void
    {
        $quarter = $this->quarterWithOnlyApartmentLessHouses();
        if (!$quarter) $this->markTestSkipped('Нет квартала только с домами без квартир.');
        $projectIds = $quarter->houseTypes()->pluck('hous_types.id');
        $pointCounts = \App\Models\MapPoint::where('objectable_type', \App\Models\HousType::class)
            ->whereIn('objectable_id', $projectIds)->get()->groupBy('objectable_id')->map->count();
        if (($pointCounts->max() ?? 0) < 2) {
            $this->markTestSkipped('Нет типового проекта с несколькими отдельными точками домов.');
        }
        $this->assertGreaterThan(1, $pointCounts->max());
        $data = app(\App\Http\Controllers\Index\MapController::class)
            ->index(app(\App\Services\PageComponents::class))->getData();
        $markers = collect(json_decode($data['mapPointsDataJson'], true))
            ->filter(fn ($point) => (int) $point['quarter_id'] === (int) $quarter->id
                && ($point['type']['type'] ?? null) === 'Realty'
                && (int) ($point['type']['type_id'] ?? 0) !== 16);
        $this->assertGreaterThan(0, $markers->count());
        $this->assertSame(
            $markers->count(),
            Quarter::mapSummaries([$quarter->id])->get($quarter->id)['houses_count'],
            'Каждая отдельная точка дома учитывается даже при общем типовом проекте.'
        );
    }

    public function test_summary_of_empty_selection_is_empty(): void
    {
        $this->assertTrue(Quarter::mapSummaries([])->isEmpty());
    }

    public function test_parking_machine_places_do_not_affect_min_price_and_houses_count(): void
    {
        $parkingHouseIds = DB::table('hous_type_realty_type')
            ->where('realty_type_id', 16)
            ->pluck('hous_type_id');

        $this->assertNotEmpty($parkingHouseIds, 'В базе нет паркингов.');

        $quarterId = DB::table('hous_type_quarter')
            ->whereIn('hous_type_id', $parkingHouseIds)
            ->value('quarter_id');

        $this->assertNotNull($quarterId, 'В базе нет паркинга, привязанного к кварталу.');

        $summary = Quarter::mapSummaries([$quarterId])->get($quarterId);
        $this->assertGreaterThan(0, $summary['parkings_count']);

        $expected = $this->expected($quarterId);
        $this->assertSame($expected['min_price'], $summary['min_price']);
        $this->assertSame($expected['houses_count'], $summary['houses_count']);
    }

    public function test_map_page_embeds_summary_into_quarter_geojson_properties(): void
    {
        $quarters = Quarter::active()->whereNotNull('polygon_json')->get();
        $quarter = $quarters->first();
        $this->assertNotNull($quarter);

        $summaries = Quarter::mapSummaries($quarters->pluck('id'));

        $controller = new \App\Http\Controllers\Index\MapController();
        $properties = $this->renderedQuarterProperties($controller, $quarter->id);

        $this->assertArrayHasKey('summary', $properties);
        $this->assertEquals($summaries[$quarter->id] ?? null, $properties['summary']);
        $this->assertSame($quarter->id, $properties['id']);
    }

    private function renderedQuarterProperties($controller, int $quarterId): array
    {
        $data = $this->invokeIndex($controller);
        foreach ($data as $feature) {
            if (($feature['properties']['id'] ?? null) == $quarterId) {
                return $feature['properties'];
            }
        }
        $this->fail('Квартал '.$quarterId.' не попал в GeoJSON карты.');
    }

    private function invokeIndex($controller): array
    {
        $response = $controller->index(app(\App\Services\PageComponents::class));
        $data = $response->getData();

        $features = json_decode($data['quartersDataJson'], true);
        $this->assertIsArray($features);
        foreach ($features as $feature) {
            $this->assertArrayHasKey('properties', $feature);
        }

        return $features;
    }

    private function quarterWithSellingApartments(): ?Quarter
    {
        $quarterId = $this->sellingBaseQuery()->groupBy('hous_type_quarter.quarter_id')
            ->pluck('hous_type_quarter.quarter_id')
            ->first();

        return $quarterId ? Quarter::find($quarterId) : null;
    }

    private function expected(int $quarterId): array
    {
        $rows = $this->sellingBaseQuery()
            ->where('hous_type_quarter.quarter_id', $quarterId)
            ->groupBy('hous_type_quarter.quarter_id')
            ->select([
                'hous_type_quarter.quarter_id as quarter_id',
                DB::raw('MIN(apartments.price) as min_price'),
                DB::raw('COUNT(DISTINCT hous_types.id) as houses_count'),
            ])
            ->get();

        $parkings = $this->apartmentsBaseQuery()
            ->where('hous_type_quarter.quarter_id', $quarterId)
            ->join('hous_type_realty_type', 'hous_type_realty_type.hous_type_id', '=', 'hous_types.id')
            ->where('hous_type_realty_type.realty_type_id', 16)
            ->groupBy('hous_type_quarter.quarter_id')
            ->select([
                'hous_type_quarter.quarter_id as quarter_id',
                DB::raw('COUNT(DISTINCT hous_types.id) as parkings_count'),
            ])
            ->get();

        $row = $rows->first();
        $noApartmentsHouses = $this->noApartmentsHousesQuery()
            ->where('hous_type_quarter.quarter_id', $quarterId)
            ->get()
            ->first();

        $noApartmentsCount = $noApartmentsHouses ? (int) $noApartmentsHouses->houses_count : 0;
        $minPrice = $row ? (float) $row->min_price : null;

        return [
            'min_price' => $minPrice,
            'price_label' => $minPrice === null && $noApartmentsCount > 0
                ? 'Индивидуальный проект'
                : null,
            'houses_count' => ($row ? (int) $row->houses_count : 0) + $noApartmentsCount,
            'parkings_count' => $parkings->isEmpty() ? 0 : (int) $parkings->first()->parkings_count,
        ];
    }

    private function noApartmentsHousesQuery()
    {
        return DB::table('hous_types')
            ->join('hous_type_quarter', 'hous_type_quarter.hous_type_id', '=', 'hous_types.id')
            ->join('map_points', function ($join) {
                $join->on('map_points.objectable_id', '=', 'hous_types.id')
                    ->where('map_points.objectable_type', \App\Models\HousType::class);
            })
            ->join('hous_type_realty_type', 'hous_type_realty_type.hous_type_id', '=', 'hous_types.id')
            ->whereIn('hous_type_realty_type.realty_type_id', $this->noApartmentsRealtyTypeIds())
            ->where('hous_types.is_disabled', false)
            ->where('hous_types.hide_for_users', false)
            ->groupBy('hous_type_quarter.quarter_id')
            ->select([
                'hous_type_quarter.quarter_id as quarter_id',
                DB::raw('COUNT(DISTINCT map_points.id) as houses_count'),
            ]);
    }

    private function noApartmentsRealtyTypeIds()
    {
        return DB::table('realty_types')
            ->where('no_apartments', 1)
            ->where('id', '!=', 16)
            ->select('id');
    }

    private function sellingBaseQuery()
    {
        return $this->apartmentsBaseQuery()
            ->whereNotIn('hous_types.id', $this->parkingHouseIds());
    }

    private function parkingHouseIds()
    {
        return DB::table('hous_type_realty_type')
            ->where('realty_type_id', 16)
            ->select('hous_type_id');
    }

    private function apartmentsBaseQuery()
    {
        return Apartment::query()
            ->from('apartments')
            ->join('floors', 'floors.id', '=', 'apartments.floor_id')
            ->join('hous_types', 'hous_types.id', '=', 'floors.hous_type_id')
            ->join('hous_type_quarter', 'hous_type_quarter.hous_type_id', '=', 'hous_types.id')
            ->where('apartments.is_disabled', 0)
            ->where('hous_types.is_disabled', false)
            ->whereNotIn('apartments.status', [2, 4])
            ->where('apartments.price', '>', 0);
    }
}
