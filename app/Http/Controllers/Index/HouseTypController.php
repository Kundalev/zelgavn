<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\HousType;
use App\Models\PurchaseTerm;
use App\Models\Apartment;
use App\Models\ApartmentDecoration;
use App\Models\ApartmentType;
use App\Models\RealtyType;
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
}
