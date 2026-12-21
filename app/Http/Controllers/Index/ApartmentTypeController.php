<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\ApartmentType;
use App\Models\Apartment;
use App\Models\ApartmentDecoration;


class ApartmentTypeController extends Controller
{

	public function show($slug){
		$page = ApartmentType::active()->where('slug', $slug)->firstOrFail();
		if (!$page->is_show_block) {
			abort(404);
		}
		$otherApartmentTypes = ApartmentType::active()->where('id', '!=', $page->id)->get();
		
		
		$apartments = $page->apartments()->whereHas('houseType', function ($q){
			$q->where('hous_types.is_disabled', 0);
		})->get();
		
		$filtersData = self::getFiltersData($apartments);
		
		return $this->view('index2024.apartment-types.show', compact('page', 'otherApartmentTypes', 'apartments', 'filtersData'));
	}
    
    
	public static function getFiltersData($apartments){
		$apartmentsData = [];
		
		$square['min'] = $square['max'] = null;
		$price['min'] = $price['max'] = null;
		
		$rooms = [];
		$hasStudio = false;
		if($apartments->isNotEmpty()){
			foreach ($apartments as $key => $apartment) {
				if($apartment->rooms && !in_array($apartment->rooms, $rooms)) $rooms[] = $apartment->rooms;
				if($apartment->studio) $hasStudio = true;
				if ($apartment->show_price && $apartment->price > 0) {
					if(!isset($price['min']) || $price['min'] > $apartment->price) $price['min'] = $apartment->price;
					if(!isset($price['max']) || $price['max'] < $apartment->price) $price['max'] = $apartment->price;
				}
				if(!isset($square['min'] ) || $square['min']  > $apartment->square_value) $square['min']  = $apartment->square_value;
				if(!isset($square['max']) || $square['max'] < $apartment->square_value) $square['max'] = $apartment->square_value;
				
				$apartmentsData[]= [
					'id' => $apartment->id,
					'price' => $apartment->show_price ? $apartment->price : null,
					'square' => $apartment->square_value,
					'rooms' => $apartment->rooms,
					'studio' => $apartment->studio ? 1 : 0,
					'decorations' => $apartment->apartmentDecorations->pluck('id')->toArray(),
					'special_offer' => optional($apartment->custom_attributes)->special_offer ? 1 : 0
				];
			}
		}
		
		$square['min'] = floor($square['min']);
		$square['max'] = ceil($square['max']);
		$hasVisiblePrices = isset($price['min'], $price['max']);
		$price['min'] = floor($price['min'] ?? 0);
		$price['max'] = ceil($price['max'] ?? 0);
		
		sort($rooms);
	
		$decorations = ApartmentDecoration::get();
		
		$filterDataJson = json_encode(array_values($apartmentsData));
		
		return compact('square','price', 'decorations', 'rooms', 'hasStudio', 'filterDataJson', 'hasVisiblePrices');
	}
}
