<?php

namespace App\Modules\Telegram;
use App\Modules\Curl;

class Telegram{

	const NOTIFICATION_BOT_TOKEN = '5855635700:AAFryNwV0trjLTOeAQehDBMvNmlL_qoOq6Y';
	const CHAT_ID = '-938199699';
	
	public static function send_notification($message){
		if(!$message) return false;
		$curl = new Curl();
		$params = [
			'chat_id' => self::CHAT_ID,
			'text' => $message,
			'parse_mode' => 'HTML'
		];
		
		$result = $curl->post('https://api.telegram.org/bot'.self::NOTIFICATION_BOT_TOKEN.'/sendMessage', $params);
//		var_dump($result);
		return true;
	}
	
	//для получения инфы о боте
	public static function get_updates(){
		$curl = new Curl();
		$result = $curl->post('https://api.telegram.org/bot'.self::NOTIFICATION_BOT_TOKEN.'/getUpdates');
		dd($result);
		
		die('end');
	}
	
	public static function test_bot_message($request){
		self::send_notification('Test bot');
		die('end');
	}
	
	public static function test(){
//		self::get_updates();
		self::send_notification('Test bot');
		if(!\Auth::check()) abort404;
		dd(1);
	}
}