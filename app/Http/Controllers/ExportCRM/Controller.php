<?php

namespace App\Http\Controllers\ExportCRM;

use App\Http\Controllers\Controller as BaseController;
use App\Jobs\SendApartmentHrefToCrm;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use \App\Modules\Curl;
use App\Models\Apartment;
use App\Models\HousType;
use App\Models\RealtyType;
use App\Models\Floor;
use App\Models\Parking;
use App\Models\Carplace;
use App\Services\ExportCRM\AddressSyncLock;
use App\Services\ExportCRM\ParkingArticleMatcher;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Controller extends BaseController
{
	public static function checkHouse($apiId){
		if(!$apiId) dd('no api id');
		$curl = new Curl;
		$result = $curl->get('https://exportcrm365.a-100.by/Main/ExportTo.svc/ExportToWithFormatted/json/ArticlesAddressForId/'.$apiId);
		
		$result = json_decode($result);
		if(!$result->result){
			dump($result);
			dd('Ответ без результатов');
		}
		
		foreach ($result->result->tisa_article as $key => $it) {
			dump($it);
		}
		
		dd('Конец');
	}
	
	public static function test(){
		// Public diagnostic entry point is disabled on the migrated server.
		\abort(410);
		
//		dd(1);
		self::syncHouseApartmentsData();
		
		dd(1);
//		self::setApartmentCrmIds(49);
		
		$curl = new Curl;

//		$result = $curl->get('https://exportcrm365.a-100.by/Main/ExportTo.svc/ExportToWithFormatted/json/ArticlesAddressForId/6eed2007-c32d-ec11-b6e5-000d3aacda06'); //Ситихаус 4.6
		$result = $curl->get('https://exportcrm365.a-100.by/Main/ExportTo.svc/ExportToWithFormatted/json/ArticlesAddressForId/85d68ba6-a0f8-ed11-8849-000d3ab7f1ee'); //Ситихаус 6.4
//		$result = $curl->get('https://exportcrm365.a-100.by/Main/ExportTo.svc/ExportToWithFormatted/json/ArticlesAddressForId/474a17f6-d0da-ed11-a7c7-002248993301'); //Лайнхаус 13.3
		
//		$result = $curl->get('https://exportcrm365.a-100.by/Main/ExportTo.svc/ExportToWithFormatted/json/ArticlesAddressForId/77b68a4a-50e9-eb11-8242-005056010bc2'); //3.9
////		$result = $curl->get('https://exportcrm365.a-100.by/Main/ExportTo.svc/ExportToWithFormatted/json/ArticlesAddressForId/191d1d63-3841-ec11-8c62-6045bd8cde86'); //3.4
//		$result = $curl->get('https://exportcrm365.a-100.by/Main/ExportTo.svc/ExportToWithFormatted/json/ArticlesAddressForId/69b171d6-35d1-ec11-a7b5-0022487ede2d'); //3.10
//		$result = $curl->get('https://exportcrm365.a-100.by/Main/ExportTo.svc/ExportToWithFormatted/json/ArticlesAddressForId/7f8ac9c5-0085-ec11-8d21-6045bd9161e7'); //4.2
//		$result = $curl->get('https://exportcrm365.a-100.by/Main/ExportTo.svc/ExportToWithFormatted/json/ArticlesAddressForId/617a7a69-3841-ec11-8c62-6045bd8cd1fb'); //Таунхаус 3.12.1
//		$result = $curl->get('https://exportcrm365.a-100.by/Main/ExportTo.svc/ExportToWithFormatted/json/ArticlesAddressForId/1dd0b854-ab53-ed11-bba2-002248993eed'); //4.1

//		foreach ($result->result->tisa_article as $key => $it) {
//			dump($it->statuscode);
//		}
		//		dump($result->result->tisa_article);
		$result = json_decode($result);
		foreach ($result->result->tisa_article as $key => $it) {
			dump($it);
		}
		dd($result);
//		$result = $result->result->tisa_article;
//		if(is_array($result)){
//			foreach ($result as $key => $it) {
//				dump($it);
//				dump($it->statuscode);
//			}
//		}
		
		dd('gg');
	}
//	

	public function sendApartmentHrefsToCRM2024($houseId){
		try {
			$houstype = HousType::whereId($houseId)->first();
			if(!$houstype) throw new Exception('House not found');

			$queued = 0;
			foreach ($houstype->floors as $floor) {
				foreach ($floor->apartments as $apartment) {
					if(!$apartment->ecrm_api_id) continue;

					SendApartmentHrefToCrm::dispatch($apartment->id)->onQueue('crm-links');
					$queued++;
				}
			}
		}catch (Exception $e){
			die('Ошибка: '.$e->getMessage());
		}
		
		return redirect()->back()->with('message-success', 'Передача '.$queued.' ссылок поставлена в очередь');
	}
	
	public static function sendHouseApartmentsHrefToCRM2024($houseId){
		set_time_limit(300);
		$houstype = HousType::with('realityTypes:id,slug')->whereId($houseId)->first();
		if(!$houstype) throw new Exception('House not found');
		
		$apartments = collect();
		if(!$houstype->floors->isEmpty()) {
			foreach ($houstype->floors as $key => $floor) {
				$apartments = $apartments->merge($floor->apartments);
			}
		}
		$errors = [];
		if(!$apartments->isEmpty()){
			foreach ($apartments as $key => $apartment) {
				try {
					self::sendApartmentHrefToCRM2024($apartment);
				}catch (\Exception $e){
					Log::error('Error in ExportCRM::sendHouseApartmentsHrefToCRM at housetype '.$houstype->title.', id: '.$houstype->id.', [apartment id: '.$apartment->id.', apartment api_id: '.$apartment->ecrm_api_id.']');
					Log::error($e->getMessage());
					
					$errors[] = 'Ошибка синхронизации '.$apartment->title.' <br>'.$e->getMessage();
				}
			}
		}
		
		return $errors;
	}
	
	public static function sendApartmentHrefToCRM2024($apartment){
		if(!$apartment->ecrm_api_id) return false;
		$apartmentHref = $apartment->getHref();
		if(!$apartmentHref) return false;
		
//		$token = '1be17f78454aef11bb00005056015763';
		$token = 'd36afa81fcf34f1ebe4d11f0c1dbdcaa';
		$url = 'https://webcrm365.a-100.by/api/article/update?token='.$token.'&id='.$apartment->ecrm_api_id;
		$data = '{"imageurl": "'.$apartmentHref.'"}';
		$options = array(
			'http' => array(
				'header'  => "Content-type: application/json\r\n" .
							 "Accept: application/json\r\n" .
							 "x-api-key: ".$token."\r\n",
				'method'  => 'PUT',
				'content' => $data,
				'timeout' => 10,
				'ignore_errors' => true
			),
			
		);

		$context  = stream_context_create($options);
		$response = file_get_contents($url, false, $context);

		if(!$response) throw new Exception('No response');
		$result = json_decode($response, 1);
		if(!empty($result['status']) && $result['status'] != 200) throw new Exception($response);
		
		return true;
	}
	
	public static function index(){
		$houstype = HousType::where('ecrm_api_id', '!=', '')->whereNotNull('ecrm_api_id')->orderBy('ecrm_updated_at', 'ASC')->get();
		$arr = [];
		foreach ($houstype as $key => $it) {
			$curl = new Curl;
			$result = $curl->get('https://exportcrm365.a-100.by/Main/ExportTo.svc/ExportToWithFormatted/json/ArticlesAddressForId/'.$it->ecrm_api_id);
			$harr = [];
			$harr['title'] = $it->title;
			$result = json_decode($result);
			if(!$result) continue;
			if(!$result->result) continue;
		
			if(is_array($result->result->tisa_article)){
				$result = $result->result->tisa_article;
				foreach ($result as $key => $it) {
					$harr['apartments'][] = [
						'title' => $it->tisa_code,
						'api_id' => $it->{'@id'},
					];
				}
			}else{
				$it = $result->result->tisa_article;
				$harr['apartments'][] = [
					'title' => $it->tisa_code,
					'api_id' => $it->{'@id'},
				];
			}
			
			$arr[] = $harr;
		}
		
		return response()->json($arr);
		die(json_encode($arr,JSON_UNESCAPED_UNICODE));
	}
	
	public static function syncHouseApartmentsData()
	{
		try{
			$eligible = HousType::where('is_disabled',0)
				->where('ecrm_api_id', '!=', '')
				->whereNotNull('ecrm_api_id');
			$candidates = (clone $eligible)->whereNull('ecrm_updated_at')->get()
				->concat((clone $eligible)->whereNotNull('ecrm_updated_at')->orderBy('ecrm_updated_at', 'ASC')->get());

			$processedId = AddressSyncLock::runFirstAvailable(
				$candidates,
				function ($candidate) {
					self::updateAddress($candidate);
				},
				function ($candidate, \Throwable $e) {
					$candidate->ecrm_updated_at = Carbon::now();
					$candidate->update();
					Log::error($e->getMessage());
				}
			);

			return $processedId !== null;
		}catch (\Throwable $e){
			Log::error($e->getMessage());
		}

		return true;
	}

	public function syncAddressManually($id)
	{
		set_time_limit(300);
		try {
			$houstype = HousType::whereKey($id)->first();
			if(!$houstype) throw new Exception('Объект не найден');
			if(!$houstype->ecrm_api_id) throw new Exception('Не заполнен ID из ExportCRM');

			$executed = AddressSyncLock::run((int) $houstype->id, function () use ($houstype) {
				self::updateAddress($houstype);
			});
			if(!$executed){
				return redirect()->back()->with('message-error', 'Синхронизация этого объекта уже выполняется');
			}
		}catch (\Throwable $e){
			Log::error('Manual ExportCRM sync failed for HousType '.$id.': '.$e->getMessage());

			return redirect()->back()->with('message-error', 'Ошибка синхронизации: '.$e->getMessage());
		}

		return redirect()->back()->with('message-success', 'Цены и статусы обновлены');
	}

	public static function updateAddress($houstype){
		if(!$houstype) return false;
		$guid = $houstype -> ecrm_api_id;
		if(!$guid) return false;
		
		$curl = new Curl;
		$curl->set_connect_time(15);
		$curl->set_timeout(120);
		$result = $curl->get('https://exportcrm365.a-100.by/Main/ExportTo.svc/ExportToWithFormatted/json/ArticlesAddressForId/'.$guid);
		if(!$result) throw new Exception('No results');
		
		$result = json_decode($result);
		if(empty($result->result->tisa_article)) throw new Exception('No results 2');
		
		$result = $result->result->tisa_article;
		if(is_array($result)){
			foreach ($result as $key => $it) {
				self::updateOrCreateApartment($houstype, $it->{'@id'}, $it);
			}
		}else{
			$it = $result;
			self::updateOrCreateApartment($houstype, $it->{'@id'}, $it);
		}
		
		$houstype->ecrm_updated_at = \Carbon\Carbon::now();
		$houstype->update();
		
		return true;
    }
    
	public static function updateOrCreateApartment($houstype, $apartmentGuid, $data){
		$apartment = Apartment::where('ecrm_api_id', $apartmentGuid)
			->whereHas('floor', function (Builder $query) use ($houstype) {
				$query->where('hous_type_id', $houstype->getKey());
			})->first();
		if(!$apartment){
			return false;
			$apartment = new Apartment();
			$apartment->is_disabled = 1;
			$apartment->ecrm_api_id = $apartmentGuid;
			$apartment->title = 'Квартира № '.(string) $data->tisa_beforebtinumber->{'#text'};
			$apartment->slug = Str::slug($apartment->title);
			if(!empty($data->tisa_floor->{'#text'}) && !empty($data->tisa_porchnumber->{'#text'})){
				$tFloor = (int) $data->tisa_floor->{'#text'};
				$tEntrance = (int) $data->tisa_porchnumber->{'#text'};
				$floor = Floor::where('hous_type_id', $houstype->id)->where('floor_number', $tFloor)->where('entrance_number', $tEntrance)->first();
				if(!$floor){
					$floor = new Floor();
					$floor->title = $tFloor.' подъезд, '.$tEntrance.' этаж';
					$floor->hous_type_id = $houstype->id;
					$floor->floor_number = $tFloor;
					$floor->entrance_number = $tEntrance;
					$floor->slug = Str::slug($floor->title);
					$floor->save();
				}
			}else{
				Log::error('Floor nor found for apartmentGuid = '.$apartmentGuid);
				return false;
			}
			
			$apartment->floor_id = $floor->id;
		}
		
		$statusCode = (int)$data->statuscode->{'#text'};
		if($statusCode == 4){
			//Свободно
			$apartment->is_disabled = 0;
		}elseif($statusCode == 2){
			///Реализовано - продана
			$apartment->is_disabled = 1;
		}
		
		$apartment->status = self::getSiteStatus($statusCode);
		$apartment->square_value = (float) $data->tisa_spacebti->{'#text'};
		if($apartment->status == 2){
			//не тянем цену, если статус продана [75277]
		}else{
			if(!empty($data->{'tisa_price'})) $apartment->price = (float) $data->tisa_price->{'#text'};
		}
		if(!empty($data->{'tisa_promoprice'})){
			$apartment->price_promo = (float) $data->tisa_promoprice->{'#text'};
		}else{
			$apartment->price_promo = null;
		}
		if(!empty($data->{'tisa_cost'})) $apartment->price_m = (float) $data->tisa_cost->{'#text'};
		if(!empty($data->{'tisa_decorationid'})){
			$apartment->furnished = true;
		}else{
			$apartment->furnished = false;
		}
		if(!empty($data->tisa_rooms)) $apartment->rooms = (int) $data->tisa_rooms->{'#text'};
		$apartment->ecrm_updated_at = \Carbon\Carbon::now();
		$apartment->save();

		return true;
	}

	public function hook(){
		try{
			$clearData = file_get_contents('php://input');
//			Storage::put('/temp/ecrmwebhook_'.\Carbon\Carbon::now()->format('d-m-y_H-i-s').'.json', $clearData);
	 		
			$clearData = str_replace('{{tisa_price}}', 'null', $clearData);
			$data = json_decode($clearData);
			if(!$data) throw new Exception('No data');
			
			if(empty($data->apiMethod)) throw new Exception('No apiMethod');
			$requestData = $data->requestData;
			if(!$requestData) throw new Exception('No requestData');
			
			if($data->apiMethod == 'updateEntity'){
				self::updateEntity($requestData);
			}else{
				throw new Exception('Not expected method');
			}

		}catch (Exception $e){
			return response()->json([
					'status' => 'error', 
					'error' => $e->getMessage()
				], 422);
		}
		
		return response()->json(['status' => 'success']);
	}
	
	
	public function updateEntity($data){
		$apartmentGuid = $data->tisa_articleid;
		if(!$apartmentGuid) throw new Exception('No tisa_articleid');
		$statusCode = (int) $data->statuscode->value;
		
		return self::updateApartmentStatusByCode($apartmentGuid, $statusCode);
    }
    
    public static function updateApartmentStatusByCode($apartmentGuid, $statusCode){
    	if(!$apartmentGuid) return false;
    	if(!$statusCode) return false;
    	
    	$siteStatus = self::getSiteStatus($statusCode);
		if(!$siteStatus) return false;
		
		$apartment = Apartment::where('ecrm_api_id', $apartmentGuid)->whereHas('floor')->first();
		if(!$apartment) return false;
		
		if($statusCode == 4){
			//Свободно
			$apartment->is_disabled = 0;
		}elseif($statusCode == 2){
			///Реализовано - продана
			$apartment->is_disabled = 1;
		}
		
		$apartment->status = $siteStatus;
		$apartment->ecrm_updated_at = \Carbon\Carbon::now();
		$apartment->update();
		
		return true;
    }
    
    public static function getSiteStatus($statusCode){
		if(!$statusCode) return 0;
		
		$siteStatus = 0;
		if($statusCode == 4){
			//Свободно
			$siteStatus = 1;
		}elseif($statusCode == 2 || $statusCode == 128){
			//продана
			$siteStatus = 2;
		}elseif($statusCode == 8){
			//забронирована
			$siteStatus = 3;
		}elseif($statusCode == 1){
			//скоро в продаже
			$siteStatus = 5;
		}
		return $siteStatus;
    }
    
	public static function setApartmentCrmIds($houseId){
		$houstype = HousType::whereId($houseId)->first();
		if(!$houstype) throw new Exception('House not found');
		if(!$houstype->ecrm_api_id) throw new Exception('ecrm_api_id not filled in house');
		$curl = new Curl;
		
		$apartments = collect();
		if(!$houstype->floors->isEmpty()){
			foreach ($houstype->floors as $key => $floor) {
				$apartments = $apartments->merge($floor->apartments);
			}
		}

//		foreach ($apartments as $key => $it) {
//			if($it->ecrm_api_id && !$it->svg_content){
//				unset($apartments[$key]);
//				$it->delete();
//			}
//		}
		
		$apartmentsArr = [];
		if($apartments->isNotEmpty()){
			foreach ($apartments as $key => $apartment) {
				$matches = [];
				preg_match('/№\s*(\d+)/', $apartment->title, $matches);
				if(empty($matches[1])){
					continue;
				}
				$flatNumber = $matches[1];
				$apartmentsArr[$flatNumber] = $apartment;
			}
		}
		
		$result = $curl->get('https://exportcrm365.a-100.by/Main/ExportTo.svc/ExportToWithFormatted/json/ArticlesAddressForId/'.$houstype->ecrm_api_id);
		if(!$result) throw new Exception('No request results');
		$result = json_decode($result);

		if($houstype->realityTypes->contains('slug', RealtyType::SLUG_PARKING_LOTS)){
			$parkingArticles = $result->result->tisa_article ?? null;
			if(!is_array($parkingArticles)){
				throw new Exception('В ответе ExportCRM нет массива парковочных мест');
			}

			return self::setParkingApartmentCrmIds(
				(int) $houstype->id,
				(string) $houstype->ecrm_api_id,
				$parkingArticles
			);
		}

		$result = $result->result->tisa_article;
		foreach ($result as $key => $it) {
			$crm_id = $it->{'@id'};
			$flatNumber = (int) $it->tisa_beforebtinumber->{'#text'};
			if(!$flatNumber) continue;
			if(!array_key_exists($flatNumber, $apartmentsArr)) throw new Exception('Квартира №'.$flatNumber.' не найдена');
			$siteApartment = $apartmentsArr[$flatNumber];
			
//			$title = 'Квартира № '.(string) $it->tisa_beforebtinumber->{'#text'};
//			$siteApartment = $apartments->get($title);
//			$title1 = 'Квартира №'.(string) $it->tisa_beforebtinumber->{'#text'};
//			if(!$siteApartment) $siteApartment = $apartments->get($title1);
//			if(!$siteApartment){
////				throw new Exception($title.' Не найдена');
//				continue;
//			}

			$siteApartment->ecrm_api_id = $crm_id;
			$siteApartment->save();
		}
		
		return true;
	}

	private static function setParkingApartmentCrmIds(int $houseTypeId, string $expectedCrmHouseId, array $articles){
		DB::transaction(function () use ($houseTypeId, $expectedCrmHouseId, $articles) {
			$lockedHouse = HousType::whereKey($houseTypeId)->lockForUpdate()->first();
			if(!$lockedHouse || (string) $lockedHouse->ecrm_api_id !== $expectedCrmHouseId){
				throw new Exception('Паркинг или его CRM ID изменился во время синхронизации');
			}

			$lockedFloors = $lockedHouse->floors()->lockForUpdate()->get();
			$lockedApartments = Apartment::whereIn('floor_id', $lockedFloors->pluck('id')->all())
				->lockForUpdate()
				->get();
			$matches = ParkingArticleMatcher::match($lockedApartments, $articles);
			$lockedApartments = $lockedApartments->keyBy('id');

			foreach ($matches as $match) {
				$apartment = $lockedApartments->get($match['apartment_id']);
				if(trim((string) $apartment->title) !== $match['title']){
					throw new Exception('Название парковочного места изменилось: ID '.$match['apartment_id']);
				}

			}

			foreach ($matches as $match) {
				$apartment = $lockedApartments->get($match['apartment_id']);
				if((string) $apartment->ecrm_api_id === $match['crm_id']){
					continue;
				}

				$apartment->ecrm_api_id = $match['crm_id'];
				$apartment->save();
			}
		});

		return true;
	}
	
	public function syncApartments($id){
		try {
			self::setApartmentCrmIds($id);
		}catch (Exception $e){
			die('Ошибка: '.$e->getMessage());
		}
		return redirect()->back()->with('message-success', 'Обновлено');
	}
	
	public static function syncParkingCarplacesData($id)
	{
		$updatedCt = 0;
		try {
			$parking = Parking::where('id', $id)->first();
			if(!$parking) throw new Exception('Паркинг не найден');
			if(!$parking->ecrm_api_id) throw new Exception('У паркинга не заполен ID из ExportCRM365');
			
			$carplaces = [];
			if($parking->parkingLevels){
				foreach ($parking->parkingLevels as $key => $parkingLevel) {
					if($parkingLevel->carplaces){
						foreach ($parkingLevel->carplaces as $key1 => $carplace) {
							if($carplace->ecrm_api_id) $carplaces[$carplace->ecrm_api_id] = $carplace;
						}
					}
				}
			}
			
			if(!$carplaces) throw new Exception('Нет машиномест с заполненным ID из ExportCRM365');
			
			$curl = new Curl;
			$result = $curl->get('https://exportcrm365.a-100.by/Main/ExportTo.svc/ExportToWithFormatted/json/ArticlesAddressForId/'.$parking->ecrm_api_id);
			if(!$result) throw new Exception('Нет ответа от ExportCRM365');
			$result = json_decode($result);
	
			if(empty($result->result) || empty($result->result->tisa_article) || !is_array($result->result->tisa_article)) throw new Exception('В ответе от ExportCRM365 нет машиномест');
			
			$result = $result->result->tisa_article;
			foreach ($result as $key => $it) {
				$crm_id = $it->{'@id'};
				if(!array_key_exists($crm_id, $carplaces)) continue;
				
				$carplace = $carplaces[$crm_id];
				
				$statusCode = (int) $it->statuscode->{'#text'};
				if($statusCode == 4){
					//Свободно
					$carplace->is_disabled = 0;
				}elseif($statusCode == 2){
					///Реализовано- продана
					$carplace->is_disabled = 1;
				}
		
				$carplace->status = self::getSiteStatus($statusCode);
				$carplace->square_value = (float) $it->tisa_spacebti->{'#text'};
				$carplace->ecrm_updated_at = \Carbon\Carbon::now();
				
				if(!empty($it->{'tisa_price'})) $carplace->price = (float) $it->tisa_price->{'#text'};
				
				$carplace->save();
				
				$updatedCt++;
			}
			
			
			
		}catch (Exception $e){
			die('Ошибка: '.$e->getMessage());
		}
		
		return redirect()->back()->with('message-success', "Обновлено машиномест: {$updatedCt}");
	}
}
