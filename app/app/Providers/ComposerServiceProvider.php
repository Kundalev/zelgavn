<?php

namespace App\Providers;

use App\Models\Page;
use App\Models\RealtyType;
use App\Models\HousType;
use App\Models\Floor;
use App\Models\Apartment;
use App\Models\PurchaseTerm;
use App\Models\ApartmentTypePage;
use App\Services\PageComponents;
use App\Services\SeoService;
use Illuminate\Support\ServiceProvider;

class ComposerServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $componentsService = resolve(PageComponents::class);

        $componentsService->loadKeys([
            PageComponents::SLUG_LEFT_MENU,
            PageComponents::SLUG_HEAD_MENU,
            PageComponents::SLUG_SETTINGS,
            PageComponents::SLUG_HOME_ABOUT_DEVELOPER,
        ]);
        
        
		view()->composer('index.components.horizontal_search', function ($view) use ($componentsService) {
			$data = $view->getData();
			$incRealtyTypes = RealtyType::where('is_disabled', 0)->whereIn('id', [3,11,12,13])->get()->keyBy('id');
			
			$query = HousType::query();
			if(!empty($data['hous_type_id'])){
				$query->where('id', $data['hous_type_id']);
			}else{
				$houseTypeIds = $incRealtyTypes->flatMap(function ($realtyType) {
					return $realtyType->housTypes->pluck('id');
				})->toArray();
				
				if($houseTypeIds){
					$query->whereIn('id', $houseTypeIds);
				}else{
					$query->where('id', 0);
				}
			}
			
			$apartments = collect();
			$houseTypes = $query->where('is_disabled', 0)->get();
			if($houseTypes){
				$apartments = $houseTypes->flatMap(function ($houseType) {
					$realityTypeId = $houseType->getRealityTypeId() ;
					return $houseType->floors->flatMap(function ($floor) use($realityTypeId) {
						$_apartments = $floor->apartmentsSelling;
						if(!$_apartments->isEmpty()){
							foreach ($_apartments as $key => $it) {
								$it->_realty_type_id = $realityTypeId;
							}
						}
						
						return $floor->apartmentsSelling;
					});
				});
			}
			
			$jsData = [];
			$jsData['inputs'] = [];
			$jsData['apartments'] = [];
			$jsData['inputs']['realtyTypes'][0] = [
				'id' => 0, 
				'title' => 'Все', 
				'name' => 'rtypes[]', 
				'value' => 0, 
			];
			$jsData['inputs']['floors'] = [];
			$jsData['inputs']['rooms'] = [];
			$jsData['inputs']['minSquare'] = $jsData['inputs']['maxSquare'] = $jsData['inputs']['minPrice'] = $jsData['inputs']['maxPrice'] = null;
			if($apartments->isNotEmpty()){
				foreach ($apartments as $key => $apartment) {
					$floor = $apartment->floorRel;
	
					$jsData['apartments'][] = [
						'id' => $apartment->id,
						'price' => (float) $apartment->price,
						'square' => (float) $apartment->square_value,
						'floor' => $floor ? $floor->floor_number : 0,
						'room' => $apartment->rooms,
						'studio' => $apartment->studio,
						'realty_type_id' => $apartment->_realty_type_id,
					];
					
					if($apartment->_realty_type_id && $incRealtyTypes->has($apartment->_realty_type_id)){
						$jsData['inputs']['realtyTypes'][$apartment->_realty_type_id] = [
							'id' => $apartment->_realty_type_id, 
							'title' => $incRealtyTypes->get($apartment->_realty_type_id)->title, 
							'name' => 'rtypes[]', 
							'value' => $apartment->_realty_type_id, 
						];
					}
					
					if($floor && !empty($floor->floor_number)){
						$jsData['inputs']['floors'][$floor->floor_number] = [
							'id' => $floor->floor_number, 
							'title' => $floor->floor_number, 
							'name' => 'floors[]', 
							'value' => $floor->floor_number, 
						];
					}
					
					if($floor && !empty($floor->floor_number)){
						$jsData['inputs']['floors'][$floor->floor_number] = [
							'id' => $floor->floor_number, 
							'title' => $floor->floor_number, 
							'name' => 'floors[]', 
							'value' => $floor->floor_number, 
						];
					}
					
					if($apartment->studio){
						$jsData['inputs']['rooms'][0] = [
							'id' => 0, 
							'title' => 'Студия', 
							'name' => 'studio', 
							'value' => 1, 
						];
					}
					
					if($apartment->rooms){
						$jsData['inputs']['rooms'][$apartment->rooms] = [
							'id' => $apartment->rooms, 
							'title' => $apartment->rooms, 
							'name' => 'rooms[]', 
							'value' => $apartment->rooms, 
						];
					}
					
					if($apartment->square_value > 0){
						if(is_null($jsData['inputs']['minSquare']) || $apartment->square_value < $jsData['inputs']['minSquare']) $jsData['inputs']['minSquare'] = (int) floor($apartment->square_value);
						if(is_null($jsData['inputs']['maxSquare']) || $apartment->square_value > $jsData['inputs']['maxSquare']) $jsData['inputs']['maxSquare'] = (int) ceil($apartment->square_value);
					}
					if($apartment->price > 0){
						if(is_null($jsData['inputs']['minPrice']) || $apartment->price < $jsData['inputs']['minPrice']) $jsData['inputs']['minPrice'] = (int) floor($apartment->price);
						if(is_null($jsData['inputs']['maxPrice']) || $apartment->price > $jsData['inputs']['maxPrice']) $jsData['inputs']['maxPrice'] = (int) ceil($apartment->price);
					}
				}
			}
			
			if(!$jsData['inputs']['minSquare']) $jsData['inputs']['minSquare'] = 0;
			if(!$jsData['inputs']['maxSquare']) $jsData['inputs']['maxSquare'] = 0;
			if(!$jsData['inputs']['minPrice']) $jsData['inputs']['minPrice'] = 0;
			if(!$jsData['inputs']['maxPrice']) $jsData['inputs']['maxPrice'] = 0;
			
			
			ksort($jsData['inputs']['floors']);
			ksort($jsData['inputs']['rooms']);
			
			$jsonJsData = json_encode($jsData);

			$inputs = $jsData['inputs'];
			
			
			$view->with(compact('jsonJsData', 'inputs'));
		});

//		view()->composer('index.components.horizontal_search_OLD', function ($view) use ($componentsService) {
//		 	$data = $view->getData();
////            $incRealtyTypes = RealtyType::query()->where('is_disabled', 0)->whereIn('id', [11,12,13])->get();
////            $incRealtyTypes = RealtyType::with('housTypes.floors')->where('is_disabled', 0)->whereIn('id', [11,12])->get();
//            $incRealtyTypes = RealtyType::with('housTypes.floors')->where('is_disabled', 0)->whereIn('id', [3,11,12,13])->get();
//			
//			$maxFloor = $minPrice = $maxPrice = 0;
//			if(!empty($data['hous_type_id'])){
//				$houseType = HousType::find($data['hous_type_id']);
//				if($houseType){
//					$maxFloor = $houseType->floors()->max('floor_number');
////					$minPrice = $houseType->apartments()->min('price');
////					$maxPrice = $houseType->apartments()->max('price');
//				}
//			}else{
//				if(!$incRealtyTypes->isEmpty()){
//					foreach ($incRealtyTypes as $key => $it) {
//						$realtyMaxFloor = $it->getMaxFloor();
//						if($realtyMaxFloor > $maxFloor) $maxFloor = $realtyMaxFloor;
//					}
//				}
//			}
//			
////			if(!empty($_COOKIE['dev'])){
////				$query = HousType::query();
////				if(!empty($data['hous_type_id'])){
////					$query->where('id', $data['hous_type_id']);
////				}else{
////					$houseTypeIds = $incRealtyTypes->flatMap(function ($realtyType) {
////						return $realtyType->housTypes->pluck('id');
////					})->toArray();
////					
////					if($houseTypeIds){
////						$query->whereIn('id', $houseTypeIds);
////					}else{
////						$query->where('id', 0);
////					}
////				}
////				
////				$apartments = collect();
////				$houseTypes = $query->where('is_disabled', 0)->get();
////				if($houseTypes){
////					$apartments = $houseTypes->flatMap(function ($houseType) {
////						return $houseType->floors->flatMap(function ($floor) {
////							return $floor->apartments;
////						});
////					});
////				}
////				
////				dd($apartments);
////			}
//			
//            $view->with(compact('incRealtyTypes', 'maxFloor'));
//        });
        
        view()->composer('index.root', function ($view) use ($componentsService) {
//            $leftMenu = $componentsService->getComponents(PageComponents::SLUG_LEFT_MENU);
            $headMenu = $componentsService->getComponents(PageComponents::SLUG_HEAD_MENU);
            $settings = $componentsService->getComponents(PageComponents::SLUG_SETTINGS);

            $seoService = resolve(SeoService::class);

            $view->with(compact('headMenu', 'settings', 'seoService'));
        });

        view()->composer('index.home.index', function ($view) use ($componentsService) {
            $settings = $componentsService->getComponents(PageComponents::SLUG_SETTINGS);

            $view->with(compact('settings'));
        });

        view()->composer('index.layouts.messengers_promo', function ($view) use ($componentsService) {
            $settings = $componentsService->getComponents(PageComponents::SLUG_SETTINGS);

            $view->with(compact('settings'));
        });
        
        view()->composer('index.contacts.index', function ($view) use ($componentsService) {
            $settings = $componentsService->getComponents(PageComponents::SLUG_SETTINGS);

            $view->with(compact('settings'));
        });
        
        
        view()->composer('index.layouts.modal-menu', function ($view) use ($componentsService) {
        	$dropMenu1 = $componentsService->getComponents(PageComponents::SLUG_DROP_MENU_1);
            $dropMenu2 = $componentsService->getComponents(PageComponents::SLUG_DROP_MENU_2);
        	$settings = $componentsService->getComponents(PageComponents::SLUG_SETTINGS);
        	
        	$excursionLink = false;
        	$excursionPage = Page::where('is_disabled',0)->find(104);
        	if($excursionPage) $excursionLink = '/pages/'.$excursionPage->slug;
        	
        	$realtyTypes = RealtyType::where('is_disabled',0)->with('housTypes')
        	->orderByRaw('CASE WHEN id = 2 THEN 1 WHEN id = 12 THEN 2 WHEN id = 11 THEN 3 WHEN id = 1 THEN 4 WHEN id = 3 THEN 5 WHEN id = 16 THEN 10 ELSE 6 END')->get();

			$housTypesIds = [];
			foreach ($realtyTypes as $key => $realtyType) {
				if(!$realtyType->housTypes->isEmpty()){
					foreach ($realtyType->housTypes as $key1 => $housType) {
						$housTypesIds[] = $housType->id;
					}
				}
				
        	}
        	$floorsIds = [];
        	if($housTypesIds){
        		$houseTypes = HousType::query()->whereIn('id',$housTypesIds)->with('floors')->get();
        		if(!$houseTypes->isEmpty()){
					foreach ($houseTypes as $key => $houseType) {
						if(!$houseType->floors->isEmpty()) {
							$floorsIds = array_merge($floorsIds, $houseType->floors()->pluck('floors.id')->toArray());
						}
        			}
				}
        	}
        	$apartmentsSellingCt = 0;
        	if($floorsIds){
				$aquery = Apartment::whereIn('floor_id', $floorsIds);
				$apartmentsSellingCt = $aquery->where('status', 1)->count();
			}

            $view->with(compact('settings','dropMenu1', 'dropMenu2', 'excursionLink', 'realtyTypes', 'apartmentsSellingCt'));
        });
        
        view()->composer('index.components.popups.auto-callback', function ($view) use ($componentsService) {
            $settings = $componentsService->getComponents(PageComponents::SLUG_SETTINGS);
            
			$days = [];
			$days[] = ['title' => 'Сегодня, '.\Carbon\Carbon::now()->format('d.m.Y'), 'value' => \Carbon\Carbon::now()->startOfDay()->timestamp];
			$days[] = ['title' => 'Завтра, '.\Carbon\Carbon::now()->add(1, 'day')->startOfDay()->format('d.m.Y'), 'value' =>  \Carbon\Carbon::now()->add(1, 'day')->startOfDay()->timestamp];
			$times = [];
			$seconds = 32400;
			while($seconds <= 72000){
				$times[] = ['title' => gmdate("H:i", $seconds),'value' => $seconds];
				$seconds += 900;
			}
		
            $view->with(compact('settings', 'days', 'times'));
        });
        
        view()->composer('index.layouts.header', function ($view) use ($componentsService) {
			$menuRealtyTypes = RealtyType::where('is_disabled',0)->with('housTypes')
			->orderByRaw('CASE WHEN id = 2 THEN 1 WHEN id = 12 THEN 2 WHEN id = 11 THEN 3 WHEN id = 1 THEN 4 WHEN id = 3 THEN 5 WHEN id = 16 THEN 10 ELSE 6 END')->get();

			$view->with(compact('menuRealtyTypes'));
        });
        
        
        //2024
        view()->composer('index2024.menus.header', function ($view) use ($componentsService) {
            $headMenu = $componentsService->getComponents(PageComponents::SLUG_HEAD_MENU);

            $view->with(compact('headMenu'));
        });
        
        view()->composer('index2024.layouts.burger', function ($view) use ($componentsService) {
            $menuInfrastructure = $componentsService->getComponents(PageComponents::SLUG_FOOTER_INFRASTRUCTURE);
            $menuDecoration = $componentsService->getComponents(PageComponents::SLUG_FOOTER_DECORATION);
            $menuClients = $componentsService->getComponents(PageComponents::SLUG_FOOTER_CLIENTS);
            $menuNavigations = $componentsService->getComponents(PageComponents::SLUG_NAVIGATION_MENU);
			
			$burgerRealtyTypes = RealtyType::active()->orderBy('order')->get();
			
            $view->with(compact('menuInfrastructure', 'menuDecoration', 'menuClients', 'burgerRealtyTypes', 'menuNavigations'));
        });
        
        view()->composer('index2024.layouts.footer', function ($view) use ($componentsService) {
            $menuInfrastructure = $componentsService->getComponents(PageComponents::SLUG_FOOTER_INFRASTRUCTURE);
            $menuDecoration = $componentsService->getComponents(PageComponents::SLUG_FOOTER_DECORATION);
            $menuClients = $componentsService->getComponents(PageComponents::SLUG_FOOTER_CLIENTS);
			
			$footerRealtyTypes = RealtyType::active()->get();
			
            $view->with(compact('menuInfrastructure', 'menuDecoration', 'menuClients', 'footerRealtyTypes'));
        });
        
//        view()->composer('index2024.inc.purchase_terms', function ($view) {
//			$purchaseTerms = PurchaseTerm::active()->get();
//			
//            $view->with(compact('purchaseTerms'));
//        });
        
        view()->composer('index2024.inc.about_developer', function ($view) use($componentsService){
        	$aboutDeveloper = $componentsService->getComponents(PageComponents::SLUG_HOME_ABOUT_DEVELOPER);
			
            $view->with(compact('aboutDeveloper'));
        });
    }

    public function register()
    {

    }
}
