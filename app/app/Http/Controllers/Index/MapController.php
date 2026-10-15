<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\HousType;
use App\Models\Infrastructure;
use App\Models\MapPoint;
use App\Models\Quarter;
use App\Services\PageComponents;

class MapController extends Controller
{
	
	

	public function index(PageComponents $pageComponents){
		$article = $pageComponents->getComponents(PageComponents::SLUG_MAP);
		
		$quarters = Quarter::active()->whereNotNull('polygon_json')->get();
		$quartersData = [];
		if($quarters->isNotEmpty()){
			foreach ($quarters as $key => $quarter) {
				$coordinates = json_decode($quarter->polygon_json, 1);
				if(empty($coordinates[0])) continue;
				
				$quartersData[] = [
					'type' => 'Feature',
					'properties' => [
						'id' => $quarter->id,
//						'name' => $quarter->shortTitle,
//						'caption' => 'Квартал'
						'name' => $quarter->title,
						'caption' => $quarter->type_title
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
					'realty_id' => 0,
					'realty_title' => '',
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
						'type_title' => 'Инфрастуктура',
					];
				}
				
					$data = $it->getPointData('genplan');
				$data['quarter_id'] = $quarterId;
				$data['type'] = $type;
				$mapPointsData[] = $data;
			}
		}
		$mapPointsDataJson = json_encode($mapPointsData);

		return $this->view('index2024.map.index', compact('article', 'mapPointsDataJson', 'quartersDataJson'));
	}
}
