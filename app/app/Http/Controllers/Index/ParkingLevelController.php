<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\Parking;
use App\Models\ParkingLevel;
use App\Models\Carplace;


class ParkingLevelController extends Controller
{
    public function show($type_slug, $floor_slug)
    {
		$parking = Parking::where([['slug', $type_slug],['is_disabled',0]])->firstOrFail();
		$parkingLevel = ParkingLevel::where([['slug', $floor_slug],['parking_id', $parking->id]])->firstOrFail();

		$typeLevelsByNumber = $parking->parkingLevels()->orderBy('level_number','DESC')->get();
		if($typeLevelsByNumber){
			foreach ($typeLevelsByNumber as $key => $it) {
				$typeLevelsByNumber[$key]->act = $it->id == $parkingLevel->id;
			}
		}
		
        return $this->view('index.parking-levels.show', compact('parking', 'parkingLevel', 'typeLevelsByNumber'));
    }
}
