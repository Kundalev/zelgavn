<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\Page;

class PageController extends Controller
{
	public function show($slug)
	{
		$page = Page::query()->whereSlug($slug)->firstOrFail();
		
		return $this->view('index2024.pages.show', compact('page'));
	}
	
//    public function show($slug)
//    {
//        $page = Page::query()->whereSlug($slug)->firstOrFail();
//
//		//Для участников семинара МАМАPRO
//		if($page->id == 153) return $this->view('index.pages.mamapro', compact('page'));
//		
//        return $this->view('index.pages.show', compact('page'));
//    }

    public function cottageTour()
    {
        return $this->view('index.pages.cottage-tour');
    }
}
