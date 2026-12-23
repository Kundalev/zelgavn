<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\HousType;
use App\Models\PurchaseTerm;
use App\Models\Apartment;
use App\Models\ApartmentDecoration;
use App\Models\ApartmentType;
use App\Models\RealtyType;
use App\Models\MapPoint;
use App\Models\Infrastructure;
use App\Models\InfrastructureGroup;
use App\Models\InfrastructureCategory;
use App\Services\GenplanHouseData;
use App\Services\GenplanMapData;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Collection;
use App\Http\Controllers\CurrencyController;

class HouseTypController extends Controller
{
	public function show($slug)
	{
		$houseType = HousType::active()
			->where([['slug', $slug], ['is_disabled', 0]])
			->with('apartments')
			->firstOrFail();

		$realtyType = $houseType->getRealityType();
		$apartmentIds = $houseType->apartments->pluck('id')->toArray();

		$searchData = $realtyType->no_apartments ? false : self::getSearchData($houseType);

		if(empty($apartmentIds)) {
			$apartmentTypes = collect();
			$decorations = collect();
		} else {
			$apartmentTypes = ApartmentType::active()
				->whereHas('apartments', fn($q) => $q->whereIn('apartments.id', $apartmentIds)->where('apartments.status', '!=', 2))
				->get();

			$decorations = ApartmentDecoration::whereHas('apartments',
				fn($q) => $q->whereIn('apartments.id', $apartmentIds)
							->where('is_disabled', 0)
							->whereNotIn('status', [0, 2])
							->whereNotNull('status')
			)->get();
		}

		if($realtyType->id === 16){
			return $this->parking($houseType, $realtyType, $searchData, $apartmentTypes, $decorations);
		}

		if($realtyType->id === 11){
			return $this->cityhouse($houseType, $realtyType, $searchData, $apartmentTypes, $decorations);
		}

		return $this->view('index2024.house-type.show', compact(
			'houseType', 'realtyType', 'searchData', 'apartmentTypes', 'decorations'
		));
	}

    public static function getSearchData($houseType){
		$floors = $houseType->floors()->distinct('floor_number')->orderBy('floor_number', 'ASC')->pluck('floor_number')->toArray();
		$rooms = [];
		$hasStudio = false;
		$apartments = $houseType->apartments;
		$apartmentsIds = $apartments->pluck('id')->toArray();
		$minPrice = $maxPrice = $minSquare = $maxSquare = null;
		if($apartments->isNotEmpty()){
			foreach ($apartments as $key => $apartment) {
				if($apartment->rooms && !in_array($apartment->rooms, $rooms)) $rooms[] = $apartment->rooms;
				if($apartment->studio) $hasStudio = true;
				if ($apartment->show_price && !$apartment->is_disabled && $apartment->price > 0) {
					if(!isset($minPrice) || $minPrice > $apartment->price) $minPrice = $apartment->price;
					if(!isset($maxPrice) || $maxPrice < $apartment->price) $maxPrice = $apartment->price;
				}
				if(!isset($minSquare) || $minSquare > $apartment->square_value) $minSquare = $apartment->square_value;
				if(!isset($maxSquare) || $maxSquare < $apartment->square_value) $maxSquare = $apartment->square_value;
			}
		}
		$hasVisiblePrices = isset($minPrice, $maxPrice);
		$minPrice = $minPrice ?? 0;
		$maxPrice = $maxPrice ?? 0;
		$prices = [
			'usd' => [
				'min' => (int) floor($minPrice),
				'max' => (int) ceil($maxPrice),
			],
			'byn' => [
				'min' => (int) round($minPrice * CurrencyController::getBynUsd(), 0, PHP_ROUND_HALF_UP),
				'max' => (int) round($maxPrice * CurrencyController::getBynUsd(), 0, PHP_ROUND_HALF_UP),
			],
			'rub' => [
				'min' => (int) floor($minPrice * (CurrencyController::getUsdRub() * 100)),
				'max' => (int) ceil($maxPrice * (CurrencyController::getUsdRub() * 100)),
			],
		];

		$minPrice = $prices['usd']['min'];
		$maxPrice = $prices['usd']['max'];

		$minSquare = floor($minSquare);
		$maxSquare = ceil($maxSquare);

		sort($rooms);
		sort($floors);

		$decorations = collect();
		$types = collect();
		if($apartmentsIds){
			$decorations = ApartmentDecoration::whereHas('apartments', function ($aquery) use($apartmentsIds){
				$aquery->whereIn('apartments.id', $apartmentsIds)->where('is_disabled', 0)->whereNotIn('status',[0,2])->whereNotNull('status');
			})->get();

			$types = ApartmentType::active()->whereHas('apartments', function ($aquery) use($apartmentsIds){
				$aquery->whereIn('apartments.id', $apartmentsIds)->where('is_disabled', 0)->whereNotIn('status',[0,2])->whereNotNull('status');
			})->get();
		}

		return compact('floors', 'rooms', 'hasStudio', 'minPrice', 'maxPrice', 'minSquare', 'maxSquare', 'decorations', 'types', 'prices', 'hasVisiblePrices');
	}

//    public function show($slug)
//    {
//        $houseType = HousType::query()->where([['slug', $slug],['is_disabled',0]])->firstOrFail();
//
//
//		$purchaseTerms = PurchaseTerm::where('is_disabled',0)->oldest('order')->get();
//		return $this->view('index2024.house-type.show', compact('houseType', 'purchaseTerms'));
//    }

    public function tooltip($id)
    {
        $houseType = HousType::query()->with('floors')->findOrFail($id);
        $floorsIds = $houseType->floors()->pluck('floors.id')->toArray();

        $apartmentsCt = $apartmentsSellingCt = 0;
        if($floorsIds){
        	$aquery = Apartment::whereIn('floor_id', $floorsIds);
        	$apartmentsCt = $aquery->count();
        	$apartmentsSellingCt = $aquery->where('status', 1)->count();
		}

		return response()->json([
			'result' => 1,
			'message' => $this->view('index.house-type.tooltip', compact('houseType','apartmentsCt', 'apartmentsSellingCt'))->render()
		]);
    }

	public function parking($houseType, $realtyType, $searchData, $apartmentTypes, $decorations)
	{
		return $this->view('index2024.house-type.show_parking', compact(
			'houseType', 'realtyType', 'searchData', 'apartmentTypes', 'decorations'
		));
	}

	public function cityhouse($houseType, $realtyType, $searchData, $apartmentTypes, $decorations)
	{
		$floors = $houseType->floors()->orderBy('floor_number')->get();

		$otherCityhouses = HousType::active()
			->whereHas('realityTypes', fn($query) => $query->where('realty_types.id', 11))
			->where('id', '!=', $houseType->id)
			->where(function ($query) {
				$query->where('hide_for_users', 0)->orWhereNull('hide_for_users');
			})
			->with(['mainImage', 'customAttributeRelation'])
			->get()
			->sortByDesc(fn($house) => $house->apartments_ct)
			->take(3)
			->values();

		$cityhouseIds = HousType::active()
			->whereHas('realityTypes', fn($query) => $query->where('realty_types.id', 11))
			->pluck('id');

		$mapPoints = MapPoint::query()
			->whereHas('objectable')
			->where(function ($query) use ($cityhouseIds) {
				$query->where(function ($query) use ($cityhouseIds) {
					$query->where('objectable_type', HousType::class)
						->whereIn('objectable_id', $cityhouseIds);
				})->orWhereIn('objectable_type', [Infrastructure::class, InfrastructureGroup::class]);
			})
			->with('objectable')
			->get();

		$housesForMap = new Collection(
			$mapPoints->pluck('objectable')->filter(fn($object) => $object instanceof HousType)->all()
		);
		app(GenplanHouseData::class)->prepare($housesForMap);

		$mapPointsData = [];
		foreach ($mapPoints as $mapPoint) {
			$data = $mapPoint->getPointData('genplan');
			if ($data) {
				$mapPointsData[] = $data;
			}
		}
		$mapPointsDataJson = json_encode($mapPointsData);

		$genplanMapData = app(GenplanMapData::class);
		$quartersDataJson = json_encode($genplanMapData->quartersData());
		$overviewPointsDataJson = json_encode($genplanMapData->pointsData());

		$infrastructureCategories = InfrastructureCategory::with('mainImage')->get()->map(function ($category) {
			$imageBase64 = null;
			if ($category->mainImage) {
				try {
					$path = $category->mainImage->path;
					if (Storage::disk('images')->exists($path)) {
						$file = Storage::disk('images')->get($path);
						$imageBase64 = 'data:image/svg+xml;base64,' . base64_encode($file);
					}
				} catch (\Throwable $e) {
					$imageBase64 = null;
				}
			}

			return [
				'id' => $category->id,
				'title' => $category->title,
				'color' => $category->hex,
				'image_base64' => $imageBase64,
				'image_url' => optional($category->mainImage)->getUrl('main'),
			];
		});
		$infrastructureCategoriesJson = json_encode($infrastructureCategories);

		$easyFinder = RealtySearchController::easyFinderData();

		return $this->view('index2024.house-type.show_cityhouse', compact(
			'houseType', 'realtyType', 'searchData', 'apartmentTypes', 'decorations',
			'floors', 'otherCityhouses', 'mapPointsDataJson', 'infrastructureCategoriesJson',
			'quartersDataJson', 'overviewPointsDataJson', 'easyFinder'
		));
	}
}
