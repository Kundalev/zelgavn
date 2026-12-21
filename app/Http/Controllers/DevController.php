<?php

namespace App\Http\Controllers;
//use Storage;
use App\Models\Image\Image;
use DB;
use App\Models\HousType;
use Illuminate\Support\Facades\Storage;

use App\Http\Controllers\Controller as BaseController;

class DevController extends BaseController
{
	
	public function sync(){
		// Public diagnostic entry point is disabled on the migrated server.
		\abort(410);
//		$path = 'images/hous-type/5q/z7w3KSXT1hSEFE1d.jpg';
//		dd(Storage::drive('images_old')->url($path));
		
//		self::test();
//		$this->syncHouses();
//		$this->syncFloors();
//		$this->syncApartments();
		dd('end');
	}
	
	public function syncApartments(){
		$oldApartments = DB::connection('old_site')->table('apartments')->get();
		
		DB::table('apartments')->where('id', '>', 0)->delete();
		foreach ($oldApartments as $key => $oldApartment) {
			DB::table('apartments')->insert((array)$oldApartment);
			
			self::syncImages('App\Models\Apartment', $oldApartment->id);
			self::syncCustomAttributes('App\Models\Apartment', $oldApartment->id);
		}
	}
	
	public function syncFloors(){
		$oldFloors = DB::connection('old_site')->table('floors')->get();
		
		DB::table('floors')->where('id', '>', 0)->delete();
		foreach ($oldFloors as $key => $oldFloor) {
			DB::table('floors')->insert((array)$oldFloor);
			
			self::syncImages('App\Models\Floor', $oldFloor->id);
			self::syncCustomAttributes('App\Models\Floor', $oldFloor->id);
		}
	}
	
	public function syncImages($type, $typeId){
		$oldImages = DB::connection('old_site')->table('images')
		->where('imageable_type', $type)
		->where('imageable_id', $typeId)
		->get();

		if(!$oldImages) return true;
		
		$paths = $oldImages->pluck('path')->toArray();
		DB::table('images')
		->where('imageable_type', $type)
		->where('imageable_id', $typeId)
		->whereNotIn('path', $paths)
		->delete();

		foreach ($oldImages as $key => $it) {
			$new =  DB::table('images')
				->where('imageable_type', $type)
				->where('imageable_id', $typeId)
				->where('path', $it->path)
				->first();
				
			$ins = (array) $it;
			unset($ins['id']);
			$ins['imageable_id'] = $typeId;
			
			self::syncImageFile($it->path);
			
			if($new){
				DB::table('images')->where('id', $new->id)->update($ins);
			}else{
				DB::table('images')->insert($ins);
			}
		}
	}
	
	public function syncCustomAttributes($type, $typeId){
		$oldAttributes = DB::connection('old_site')->table('custom_attributes')
		->where('attributable_type', $type)
		->where('attributable_id', $typeId)
		->first();
		if(!$oldAttributes) return true;
		
		$newAttributes = DB::table('custom_attributes')
		->where('attributable_type', $type)
		->where('attributable_id', $typeId)
		->first();
		
		$ins = (array) $oldAttributes;
		unset($ins['id']);
		$ins['attributable_id'] = $typeId;
		if($newAttributes){
			DB::table('custom_attributes')->where('id', $newAttributes->id)->update($ins);
		}else{
			DB::table('custom_attributes')->insert($ins);
		}
		
		return true;
	}
	
	
	public function syncHouses(){
		$oldHouseTypes = DB::connection('old_site')->table('hous_types')->get();

		foreach ($oldHouseTypes as $key => $oldHouseType) {
//		if($oldHouseType->id != 54) continue;
			$houseType = HousType::where('id', $oldHouseType->id)->first();
			if(!$houseType) $houseType = new HousType();
			
			self::syncHouseCustomAttributes($houseType);
			self::syncHouseImages($houseType);
			$houseType->fill((array) $oldHouseType);
			$houseType->save();
		}
	}
	
	public static function syncHouseImages($houseType){
		

//		
//		return true;
		$oldImages = DB::connection('old_site')->table('images')
		->where('imageable_type', 'App\Models\HousType')
		->where('imageable_id', $houseType->id)
		->get();

		if(!$oldImages) return true;
		
		$paths = $oldImages->pluck('path')->toArray();
		DB::table('images')
		->where('imageable_type', 'App\Models\HousType')
		->where('imageable_id', $houseType->id)
		->whereNotIn('path', $paths)
		->delete();

		foreach ($oldImages as $key => $it) {
			$new =  DB::table('images')
				->where('imageable_type', 'App\Models\HousType')
				->where('imageable_id', $houseType->id)
				->where('path', $it->path)
				->first();
				
			$ins = (array) $it;
			unset($ins['id']);
			$ins['imageable_id'] = $houseType->id;
			
			self::syncImageFile($it->path);
			
			if($new){
				DB::table('images')->where('id', $new->id)->update($ins);
			}else{
				DB::table('images')->insert($ins);
			}
		}
	}
	
	public static function syncHouseCustomAttributes($houseType){
		$oldAttributes = DB::connection('old_site')->table('custom_attributes')
		->where('attributable_type', 'App\Models\HousType')
		->where('attributable_id', $houseType->id)
		->first();
		
		$newAttributes = DB::table('custom_attributes')
		->where('attributable_type', 'App\Models\HousType')
		->where('attributable_id', $houseType->id)
		->first();
		
		$ins = (array) $oldAttributes;
		unset($ins['id']);
		$ins['attributable_id'] = $houseType->id;
		if($newAttributes){
			DB::table('custom_attributes')->where('id', $newAttributes->id)->update($ins);
		}else{
			DB::table('custom_attributes')->insert($ins);
		}
		
		return true;
	}
	
	
	public static function syncImageFile($path){
		if(!$path) return false;
		if(Storage::drive('images')->exists($path)) return true;
		if(!Storage::drive('images_old')->exists($path)) return false;
		
		Storage::disk('images')->put($path, Storage::disk('images_old')->get($path));
	}
	
	public static function test(){
//		$path = 'images-temp/aoVot6tOCeu4ZX4V.jpg';
//	
//		$disk = Storage::drive('images');
//		dd($disk->files('images-temp'));
//		dd($disk->exists($path));
		$img = Image::find('9057');
		echo ($img->getUrl());
dd(1);
		$key = config('images.key');
		$salt = config('images.salt');
		$imageUrl = 'http://178.172.244.143:9000/zelgavan/images/story/wG/QYSq07oaiOGEngF4.jpg';
//		$imageUrl = config('images.url');
		
		
		// Кодируем URL изображения в base64
		$encodedUrl = base64_encode($imageUrl);
		
		// Создаем подпись с использованием ключа и соли
		$signature = hash('sha256', $key . $salt . $encodedUrl);
		
		// Формируем финальную ссылку
		$finalLink = config('images.url')."/plain/" . $signature . "/" . $encodedUrl;
    
//		echo "Сгенерированная ссылка: " . $finalLink;

		echo config('images.url').'/'.$signature.'/pr:sharp/rs:fill:0:0:0/g:sm/plain/'.$imageUrl;
		dd('end');
	}
}