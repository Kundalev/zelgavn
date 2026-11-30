<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\HousType;
use App\Models\Infrastructure;
use App\Models\MapPoint;
use App\Models\Quarter;
use App\Models\InfrastructureGroup;
use App\Services\GenplanHouseData;
use Illuminate\Database\Eloquent\Collection;
use App\Services\PageComponents;
use Illuminate\Support\Facades\View;

class MapController extends Controller
{



    public function index(PageComponents $pageComponents){
        $article = $pageComponents->getComponents(PageComponents::SLUG_MAP);

        $quarters = Quarter::active()->whereNotNull('polygon_json')->with('mapImage')->get();
        $quartersSummaries = Quarter::mapSummaries($quarters->pluck('id'));
        $quartersData = [];
        if($quarters->isNotEmpty()){
            foreach ($quarters as $key => $quarter) {
                $coordinates = json_decode($quarter->polygon_json, 1);
                if(empty($coordinates[0])) continue;

                $quartersData[] = [
                    'type' => 'Feature',
                    'properties' => [
                        'id' => $quarter->id,
                        'name' => $quarter->title,
                        'caption' => $quarter->type_title,
                        'summary' => $quartersSummaries[$quarter->id] ?? null,
                        'image_url' => optional($quarter->mapImage)->getUrl('preview', $quarter),
                    ],
                    'geometry' => [
                        'type' => 'Polygon',
                        'coordinates' => [$coordinates]
                    ]
                ];
            }
        }

        $quartersDataJson = json_encode($quartersData);

        $mapPoints = MapPoint::whereHas('objectable')->with('objectable')->get();
        $mapPoints->loadMorph('objectable', [
            Infrastructure::class => ['mainImage'],
            InfrastructureGroup::class => ['infrastructures'],
        ]);
        $infrastructures = Infrastructure::where('infrastructure_category_id', 12)->with('mapPoint')->get();
        $parkingHouses = new Collection();
        foreach ($infrastructures as $infrastructure) {
            if (!$infrastructure->mapPoint) continue;
            $house = HousType::where('slug', $infrastructure->slug)->first();
            if ($house) $parkingHouses->put($infrastructure->id, $house);
        }
        $houses = new Collection($mapPoints->pluck('objectable')->filter(fn ($it) => $it instanceof HousType)->all());
        $houses = new Collection(array_merge($houses->all(), $parkingHouses->all()));
        app(GenplanHouseData::class)->prepare($houses);

        $mapPointsData = [];
        if($mapPoints->isNotEmpty()){
            foreach ($mapPoints as $key => $it) {
                $quarterId = 0;
                $type = [
                    'type' => false,
                    'type_id' => 0,
                    'type_title' => '',
                ];

                $obj = $it->objectable;
                if($obj instanceof HousType){
                    $quarter = $obj->quarters->first();
                    if($quarter) $quarterId = $quarter->id;

                    $realtyType = $obj->realityTypes->first();
                    if($realtyType){
                        $type = [
                            'type' => 'Realty',
                            'type_id' => $realtyType->id,
                            'type_title' => $realtyType->title,
                        ];
                    }
                }elseif($obj instanceof Infrastructure){
                    $type = [
                        'type' => 'Infrastructure',
                        'type_id' => 0,
                        'type_title' => 'Инфраструктура',
                    ];
                }

                $data = $it->getPointData('genplan');
                $data['quarter_id'] = $quarterId;
                $data['type'] = $type;
                $mapPointsData[] = $data;
            }
        }

        foreach ($infrastructures as $infrastructure) {
            if (!$infrastructure->mapPoint) {
                continue;
            }

            $house = $parkingHouses->get($infrastructure->id);
            if (!$house) {
                continue;
            }

            $quarter = $house->quarters->first();
            $quarterId = $quarter ? $quarter->id : 0;

            $type = [
                'type' => 'Realty',
                'type_id' => 0,
                'type_title' => '',
            ];

            $realtyType = $house->realityTypes->first();
            if ($realtyType) {
                $type['type_id'] = $realtyType->id;
                $type['type_title'] = $realtyType->title;
            }

            $data = ['html' => '', 'coordinates' => [$infrastructure->mapPoint->coordinates->lat, $infrastructure->mapPoint->coordinates->lng]];

            $html = '';
            $view = 'index2024.map-points.balloons.hous_type';
            if (View::exists($view)) {
                $html = view($view, ['object' => $house, 'context' => 'genplan', 'isParking' => true, 'mapNumber' => trim((string) $infrastructure->mapPoint->display_number),])->render();
                $html = str_replace('"', "'", $html);
            }
            $data['html'] = $html;

            $data['quarter_id'] = $quarterId;
            $data['type'] = $type;
            $data['url'] = $house->slug ? 'realty-type/' . $house->slug : null;

            $mapPointsData[] = $data;
        }

        $mapPointsDataJson = json_encode($mapPointsData);

        return $this->view('index2024.map.index', compact('article', 'mapPointsDataJson', 'quartersDataJson'));
    }
}
