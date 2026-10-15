<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Services\PageComponents;

class SmartHouseController extends Controller
{
    public function index(PageComponents $pageComponents)
    {
    	if(!\Auth::check()) abort(404);
    	$smartHouse = $pageComponents->getComponents(PageComponents::SLUG_SMART_HOUSE_TEXT);

    	
//    	return $this->view('index.smart-house.index', compact('smartHouse'), [], true);
    	return $this->view('index.smart-house.index', compact('smartHouse'));
//        $sliders = AboutDeveloperSlider::all();
//        $aboutDeveloper = $pageComponents->getComponents(PageComponents::SLUG_ABOUT_DEVELOPER);
//
//        return $this->view('index.about-developer.index', compact('sliders', 'aboutDeveloper'), [], true);
    }
}
