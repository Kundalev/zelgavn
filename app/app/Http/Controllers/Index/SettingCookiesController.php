<?php

namespace App\Http\Controllers\Index;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cookie;
use App\Http\Controllers\Controller;

class SettingCookiesController extends Controller
{
    public function settingCookies(Request $request)
    {
        $minutes = 525600;
        $response = new Response('Hello World');
        $response->withCookie(cookie('ACCEPT_COOKIES', 'Y', $minutes, '/'));
        $get_all_cookies = Cookie::get();
            dd($get_all_cookies);
        return $response;
        Cookie::make('ACCEPT_COOKIES', 'Y', $minutes);
        $data['func-cookies'] = $request->input('func-cookies');
        $data['analit-cookies'] = $request->input('analit-cookies');

        if($data['func-cookies'] == 'on'){
            Cookie::forever('ACCEPT_COOKIES_FUNC', 'Y');
            $get_all_cookies = Cookie::get();
//            dd($get_all_cookies);
//            dd(Cookie::get('laravel_session'));
            dd(Cookie::has('ACCEPT_COOKIES_FUNC'));
        }else{
            Cookie::forget('ACCEPT_COOKIES_FUNC');
        }
        if($data['analit-cookies'] == 'on'){
            Cookie::make('ACCEPT_COOKIES_ANALIT', 'Y', 525600);
            //dd($get_all_cookies);
        }else{
            Cookie::forget('ACCEPT_COOKIES_ANALIT');
        }


    }

    public function create(){
        return $this->view('index.cookie.setting');
    }

}
