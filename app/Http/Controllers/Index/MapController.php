<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\HousType;
use App\Models\Infrastructure;
use App\Models\MapPoint;
use App\Models\Quarter;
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
                    $quarter = $obj->getQuarter();
                    if($quarter) $quarterId = $quarter->id;

                    $realtyType = $obj->getRealityType();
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

        $infrastructures = Infrastructure::where('infrastructure_category_id', 12)
            ->with(['mapPoint'])
            ->get();

        foreach ($infrastructures as $infrastructure) {
            if (!$infrastructure->mapPoint) {
                continue;
            }

            $house = HousType::where('slug', $infrastructure->slug)->first();
            if (!$house) {
                continue;
            }

            $quarter = $house->getQuarter();
            $quarterId = $quarter ? $quarter->id : 0;

            $type = [
                'type' => 'Realty',
                'type_id' => 0,
                'type_title' => '',
            ];

            $realtyType = $house->getRealityType();
            if ($realtyType) {
                $type['type_id'] = $realtyType->id;
                $type['type_title'] = $realtyType->title;
            }

            $data = $infrastructure->mapPoint->getPointData('genplan');

            $html = '';
            $view = 'index2024.map-points.balloons.hous_type';
            if (View::exists($view)) {
                $html = view($view, ['object' => $house, 'context' => 'genplan', 'isParking' => true,])->render();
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
