<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller as BaseController;
use App\Services\PageComponents;

class CurrencyController extends BaseController
{
	
	public static function parseCurrencies(){
		try{
			$options = array(
				"ssl"=>array(
					"verify_peer"=>false,
					"verify_peer_name"=>false,
				),
			);
	
			$nbrb_json = file_get_contents('https://www.nbrb.by/api/exrates/rates?periodicity=0', false, stream_context_create($options));
			if($nbrb_json){
				$nbrb_json = json_decode($nbrb_json, 1);
				foreach ($nbrb_json as $key => $it) {
					$nbrb[$it['Cur_Abbreviation']] = $it;
				}
			}
			if(!$nbrb) throw new Exception('No NBRB rates');
			if(empty($nbrb['USD']['Cur_OfficialRate'])) throw new Exception('No NBRB USD rates');
			
			$usd = (float) $nbrb['USD']['Cur_OfficialRate'];
			
			if(empty($nbrb['RUB']['Cur_OfficialRate'])) throw new Exception('No NBRB RUB rates');
			$rub = (float) $nbrb['RUB']['Cur_OfficialRate'];
			
			$usd_rub = $usd / $rub;
			
			$componentService = resolve(PageComponents::class);
			$component = $componentService->getComponents(PageComponents::SLUG_RATES);
			$component->saveCustomAttributes([
				'byn_usd' => $usd,
				'usd_rub' => $usd_rub,
			]);
			
		}catch (Exception $e){
			Log::error($e->getMessage());
		}
		
		return true;
	}
		
	public static function getBynUsd(){
		static $rate;
		if(isset($rate)) return $rate;
		
		$componentService = resolve(PageComponents::class);
		$componentService->loadKeys([
            PageComponents::SLUG_RATES,
        ]);
		$setting = $componentService->getComponents(PageComponents::SLUG_RATES);
		
		return $rate = (float) $setting->custom_attributes->byn_usd;
	}
	
	public static function getUsdByn(){
		static $rate;
		if(isset($rate)) return $rate;
		
		$componentService = resolve(PageComponents::class);
		$componentService->loadKeys([
            PageComponents::SLUG_RATES,
        ]);
		$setting = $componentService->getComponents(PageComponents::SLUG_RATES);
		return $rate = (float) 1 / $setting->custom_attributes->byn_usd;
	}
	
	public static function getUsdRub(){
		static $rate;
		if(isset($rate)) return $rate;
		
		$componentService = resolve(PageComponents::class);
		$componentService->loadKeys([
            PageComponents::SLUG_RATES,
        ]);
		$setting = $componentService->getComponents(PageComponents::SLUG_RATES);
		
		return $rate = (float) $setting->custom_attributes->usd_rub;
	}
}
