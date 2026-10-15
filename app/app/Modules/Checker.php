<?php

namespace App\Modules;
use App\Modules\Telegram\Telegram;
use App\Modules\Curl;
use App\Http\Controllers\Index\UserRequestController;
//use App\Http\Requests\UserRequest;

use App\Services\PageComponents;

class Checker {

	public static function manualCheck(){
		self::checkUserRequest();
	}
	
	public static function checkUserRequest(){
		$params = [ 
			'formData' => 'Заказать звонок (test)',
			'name' => 'Тестер тестерович',
			'phone' => '+375 (29) 961-11-11',
//			'phone' => '+375 (29) 111-11-11',
			'personal_data' => 'on',
		];
		$url = route('index.user.request.store');
		
		return self::check($url, $params);
	}
	
	public static function check($url, $params){
		$curl = new Curl();
		$result = $curl->post(route('index.user.request.store'), $params);
		
		$error = false;
		if(!$result){
			$error = 'Ошибка ответа';
		}else{
			$result = json_decode($result,1);
			if(!$result){
				$error = 'Ошибка ответа 2';
			}else{
				if(!$result['result']){
					$error = $result['message'];
				}
			}
		}
		
		if($error){
			$message = '<b>Данные формы</b>'.PHP_EOL;
			foreach ($params as $key => $value) {
				$message .= '<b>'.$key.': </b>'.$value.PHP_EOL;
			}
			$message .= PHP_EOL.'<b>Ошибка</b>'.PHP_EOL;
			$message .= $error;
			
			Telegram::send_notification($message);
		}
		
		return true;
	}
	
}