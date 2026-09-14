<?php

namespace App\Http\Controllers\Index;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Models\Region;
use App\Models\RequestCategory;
use App\Http\Controllers\Controller;

class PopupsController extends Controller
{
	public function show($slug, Request $request){
		$viewName = 'index2024.popups.'. Str::snake($slug);
		
		if(method_exists($this, $slug)){
			return call_user_func(array($this, $slug), $slug, $request);
		}
		
		if (view()->exists($viewName)){
			return response()->json([
				'result' => true,
				'message' => view($viewName)->with(request()->post())->render()
			]);
		}
		
		return response()->json([
			'result' => false,
			'view' => $viewName,
			'message' => 'Ошибка'
		], 422);
	}
}
