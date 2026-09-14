<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\RealtyType;
use App\Models\ApartmentType;
use App\Models\PurchaseTerm;
use App\Services\PageComponents;

class ImmovableController extends Controller
{
	public function index(PageComponents $pageComponents)
	{
		$pageComponents->loadKeys([PageComponents::SLUG_IMMOVABLES_TEXT, PageComponents::SLUG_IMMOVABLES_APARTMENT_TYPES]);
		$immovablesText = $pageComponents->getComponents(PageComponents::SLUG_IMMOVABLES_TEXT);
		$immovablesApartmentTypes = $pageComponents->getComponents(PageComponents::SLUG_IMMOVABLES_APARTMENT_TYPES);
		 
		$realtyTypes = RealtyType::active()->orderBy('order')->get();
	
		$apartmentTypes = ApartmentType::active()->get();
		
		$purchaseTerms = PurchaseTerm::active()->get();
		
		return $this->view('index2024.immovables.index', compact('realtyTypes', 'apartmentTypes', 'immovablesText', 'immovablesApartmentTypes', 'purchaseTerms'));
	}
//    
//     public function index(PageComponents $pageComponents)
//    {
//        $pageComponents->loadKeys([PageComponents::SLUG_SETTINGS, PageComponents::SLUG_IMMOVABLES_TEXT]);
//
//        $settings = $pageComponents->getComponents(PageComponents::SLUG_SETTINGS);
//        $immovablesText = $pageComponents->getComponents(PageComponents::SLUG_IMMOVABLES_TEXT);
//
//        $realtyTypeCottages = RealtyType::query()->where([['slug', RealtyType::SLUG_COTTAGES],['is_disabled',0]])->first();
//        $realtyTypeLinehouses = RealtyType::query()->where([['slug', RealtyType::SLUG_LINEHOUSES],['is_disabled',0]])->first();
//        $realtyTypeTaunhausy = RealtyType::query()->where([['slug', RealtyType::SLUG_TAUNHAUSY],['is_disabled',0]])->first();
//        $realtyTypeUrbanVilla = RealtyType::query()->where([['slug', RealtyType::SLUG_URBANVILLA],['is_disabled',0]])->first();
//        $realtyTypeCityHouse = RealtyType::query()->where([['slug', RealtyType::SLUG_CITYHOUSE],['is_disabled',0]])->first();
//        $realtyTypeUrbanHouses = RealtyType::query()->where([['slug', RealtyType::SLUG_URBANHOUSES],['is_disabled',0]])->first();
//        $realtyTypeDuplex = RealtyType::query()->where([['slug', RealtyType::SLUG_DUPLEX],['is_disabled',0]])->first();
//        $realtyTypeParking = RealtyType::query()->where([['slug', RealtyType::SLUG_PARKING_LOTS],['is_disabled',0]])->first();
//
//        $realtyTypes = RealtyType::query()->where('is_disabled', 0)->whereIn('id', [11,12])->get();
//
//        $data = compact('settings', 'realtyTypeCottages', 'realtyTypeLinehouses', 'realtyTypeTaunhausy',
//         'realtyTypeUrbanVilla', 'realtyTypeCityHouse','realtyTypeUrbanHouses','realtyTypeDuplex', 'immovablesText', 'realtyTypes', 'realtyTypeParking');
//
//        return $this->view('index.immovables.index', $data, [], true);
//    }
}
