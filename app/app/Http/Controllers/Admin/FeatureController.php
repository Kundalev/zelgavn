<?php

namespace App\Http\Controllers\Admin;

use App\Models\Feature;
use Illuminate\Http\Request;
use App\Models\Page;

class FeatureController extends Controller
{
	 protected function getModel()
    {
        return Feature::class;
    }

     protected function save(Request $request, $model)
    {
        $model = parent::save($request, $model);
        $model->syncImages($request->input('images', []));

        return $model;
    }
    
    protected function getFormViewData(Request $request, $model)
    {
    	$pages = Page::all();
    	$selectPages = array();
    	$selectPages[0] = 'Нет';
		foreach ($pages as $key => $page) {
			$title = $page->custom_attributes['title'];
			if(!$title) continue;
			$selectPages[$page->id] = $page->custom_attributes['title'];
    	}

        return array_merge(
            parent::getFormViewData($request, $model),
            [
            	'getPages' => $selectPages,
            ]
        );
    }
    
    
}

