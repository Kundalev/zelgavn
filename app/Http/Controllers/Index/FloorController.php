<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\HousType;
use App\Models\Floor;
use App\Models\Apartment;


class FloorController extends Controller
{
	public function show($type_slug, $floor_slug)
	{
		$houseType = HousType::where([['slug', $type_slug],['is_disabled',0]])->orWhere(fn ($q) => $q->where('slug', $type_slug)->where('id', 20))->firstOrFail();

		$floor = Floor::where([['slug', $floor_slug],['hous_type_id', $houseType->id]])->firstOrFail();

		$typeFloorsByFloorNumber = $houseType->floors()->where(['entrance_number' => $floor->entrance_number])->orderBy('floor_number','DESC')->get();
		if($typeFloorsByFloorNumber){
			foreach ($typeFloorsByFloorNumber as $key => $it) {
				$typeFloorsByFloorNumber[$key]->act = false;
				if($it->id == $floor->id){
					$typeFloorsByFloorNumber[$key]->act = true;
				}
			}
		}

		$typeFloorsByEntranceNumber = $houseType->floors()->where(['floor_number' => $floor->floor_number])->orderBy('entrance_number','ASC')->get();
		if($typeFloorsByEntranceNumber){
			foreach ($typeFloorsByEntranceNumber as $key => $it) {
				$typeFloorsByEntranceNumber[$key]->act = false;
				if($it->id == $floor->id){
					$typeFloorsByEntranceNumber[$key]->act = true;
				}
			}
		}

		$apartments = $floor->apartments()
			->where('status','!=', 0)
			->whereHas('image')
			->with('customAttributeRelation')
			->get();
		$apartmentsAll = $floor->apartmentsAll;

		$purchaseTerms = collect();
		$realtyType = $houseType->getRealityType();
		if($realtyType) $purchaseTerms = $realtyType->purchaseTerms()->active()->get();
		$viewData = compact('houseType', 'floor', 'typeFloorsByFloorNumber', 'typeFloorsByEntranceNumber', 'apartments', 'apartmentsAll', 'purchaseTerms');
		if (str_starts_with($houseType->slug, 'sitihaus-') && $floor->getSeoTitle()) {
			$viewData = ['floor' => $floor] + $viewData;
		}
		return $this->view('index2024.floors.show', $viewData);
	}
}
