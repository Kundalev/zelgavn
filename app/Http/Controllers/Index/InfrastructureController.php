<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Services\PageComponents;
use App\Services\GenplanHouseData;
use Illuminate\Database\Eloquent\Collection;
use App\Models\Image\Image;
use App\Models\Infrastructure;
use App\Models\InfrastructureCategory;
use App\Models\MapPoint;
use App\Models\Quarter;
use App\Models\RealtyType;
use App\Models\HousType;
use App\Models\InfrastructureGroup;
use Illuminate\Support\Facades\Storage;

class InfrastructureController extends Controller
{
    public function index(PageComponents $pageComponents)
    {
        $article = $pageComponents->getComponents(PageComponents::SLUG_INFRASTRUCTURE);
        if (!$article) abort(404);

        $categories = InfrastructureCategory::with(['infrastructure.mainImage.imageable', 'infrastructure.infrastructureGroup', 'mainImage.imageable'])->orderBy('order', 'ASC')->get();

        $groups = InfrastructureGroup::with('infrastructures')->get();

        $mapPoints = MapPoint::whereHas('objectable')->with('objectable')->get();
        $mapPoints->loadMorph('objectable', [
            Infrastructure::class => ['mainImage.imageable'],
            InfrastructureGroup::class => ['infrastructures.mainImage.imageable'],
        ]);
        $houses = new Collection($mapPoints->pluck('objectable')->filter(fn ($object) => $object instanceof HousType)->all());
        app(GenplanHouseData::class)->prepare($houses);
        $houses->loadMissing(['mainImage.imageable', 'mapBalloon.imageable']);

        $realtyTypes = RealtyType::active()->orderBy('order', 'ASC')->get();
        $realtyFilters = [];
        foreach ($realtyTypes as $type) {
            $realtyFilters[] = [
                'id' => $type->id,
                'title' => $type->title,
                'type' => 'Realty'
            ];
        }

        $infrastructureFilters = [];
        $infrastructureCategories = InfrastructureCategory::with('infrastructure')->get();
        foreach ($infrastructureCategories as $category) {
            foreach ($category->infrastructure as $item) {
                $infrastructureFilters[] = [
                    'id' => $item->id,
                    'title' => $item->title,
                    'type' => 'Infrastructure'
                ];
            }
        }

        $allFilters = array_merge($realtyFilters, $infrastructureFilters);
        $filtersJson = json_encode($allFilters);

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
                        'infrastructure_category_id' => $obj->infrastructure_category_id,
                        'status' => $obj->getStatusText(),
                        'url' => $it->url,
                        'infrastructure_id' => $obj->id ?? 0,
                    ];
                }elseif($obj instanceof InfrastructureGroup){
                    $type = [
                        'type' => 'InfrastructureGroup',
                        'title' => $obj->title,
                        'objects' => $obj->infrastructures->map(function($item) {
                            return [
                                'id' => $item->id,
                                'title' => $item->title,
                                'slug' => $item->slug,
                                'year' => $item->year,
                                'address' => $item->address,
                                'work_time' => is_string($item->work_time) ? json_decode($item->work_time, true) : $item->work_time,
                                'status' => $item->getStatusText(),
                                'infrastructure_category_id' => $item->infrastructure_category_id,
                                'infrastructure_group_id' => $item->infrastructure_group_id,
                                'image_url' => optional($item->mainImage)->getUrl('main'),
                                'created_at' => $item->created_at,
                                'updated_at' => $item->updated_at,
                            ];
                        }),
                    ];
                }

                $data = $it->getPointData();
                $data['quarter_id'] = $quarterId;
                $data['type'] = $type;

                $mapPointsData[] = $data;
            }
        }

        $mapPointsDataJson = json_encode($mapPointsData);

        $categoriesJson = $categories->map(function ($category) {
            $imageBase64 = null;
            if ($category->mainImage) {
                $s3Path = $category->mainImage->path;

                if (Storage::disk('images')->exists($s3Path)) {
                    $file = Storage::disk('images')->get($s3Path);
                    $imageBase64 = 'data:image/svg+xml;base64,' . base64_encode($file);
                }
            }
            return [
                'id' => $category->id,
                'title' => $category->title,
                'order' => $category->order,
                'image_base64' => $imageBase64,
                'image_url' => optional($category->mainImage)->getUrl('main'),
                'color' => $category->hex,
                'countItems' => $category->infrastructure->count(),
                'infrastructures' => $category->infrastructure->map(function ($infrastructure) {
                    return [
                        'id' => $infrastructure->id,
                        'group' => $infrastructure->infrastructureGroup ? new Collection([$infrastructure->infrastructureGroup]) : new Collection(),
                        'status' => $infrastructure->getStatusText(),
                        'title' => $infrastructure->title,
                        'address' => $infrastructure->address,
                        'work_time' => $infrastructure->work_time,
                        'image_url' => optional($infrastructure->mainImage)->getUrl('main'),
                    ];
                }),
            ];
        });


        $categoriesJson = json_encode($categoriesJson);

        return $this->view('index2024.pages.infrastructure', compact(
            'article',
            'categories',
            'categoriesJson',
            'mapPointsDataJson',
            'filtersJson'
        ));
    }
}
