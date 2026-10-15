<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\HousType;
use App\Models\MapPoint;
use App\Models\RealtyType;
use Illuminate\Support\Facades\DB;

class RealtyTypController extends Controller
{
	public function show($slug)
	{
		$realtyType = RealtyType::where([
			['slug', $slug],
			['is_disabled', 0],
		])->with([
			'housTypes.customAttributeRelation',
			'housTypes.images',
			'housTypes.mainImage',
			'housTypes.mapBalloon',
			'housTypes.quarters',
			'housTypes.realityTypes',
		])->firstOrFail();

		$houseTypes = $realtyType->housTypes;
		$houseTypeIds = $houseTypes->pluck('id')->all();
		$mapPointsData = [];

		if ($houseTypeIds) {
			$availability = DB::table('floors')
				->join('apartments', 'apartments.floor_id', '=', 'floors.id')
				->whereIn('floors.hous_type_id', $houseTypeIds)
				->where('apartments.is_disabled', 0)
				->where('apartments.status', '!=', 2)
				->where('apartments.status', '!=', 4)
				->groupBy('floors.hous_type_id')
				->selectRaw('floors.hous_type_id, COUNT(*) as available_apartments_count, MIN(CASE WHEN apartments.price_m > 0 THEN apartments.price_m END) as available_min_price_m')
				->get()
				->keyBy('hous_type_id');

			foreach ($houseTypes as $houseType) {
				$row = $availability->get($houseType->id);
				$houseType->setAttribute('available_apartments_count', (int) ($row->available_apartments_count ?? 0));
				$houseType->setAttribute(
					'available_min_price_m',
					$houseType->id === 26 ? 0 : (float) ($row->available_min_price_m ?? 0)
				);
			}

			$houseTypesById = $houseTypes->keyBy('id');
			$mapPoints = MapPoint::where('objectable_type', HousType::class)
				->whereIn('objectable_id', $houseTypeIds)
				->get();

			foreach ($mapPoints as $mapPoint) {
				$houseType = $houseTypesById->get($mapPoint->objectable_id);
				if (!$houseType) {
					continue;
				}

				$mapPoint->setRelation('objectable', $houseType);
				$mapPointsData[] = $mapPoint->getPointData('realty-type');
			}
		}

		$mapPointsDataJson = json_encode($mapPointsData);

		return $this->view('index2024.realty-type.show', compact('realtyType', 'mapPointsDataJson'));
	}
}
