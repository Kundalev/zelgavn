<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Services\PageComponents;
use App\Models\RealtyType;
use App\Models\Story;
use App\Models\Advantage;

class HomeController extends Controller
{

	public function index(PageComponents $pageComponents)
	{
		$fsArticles = Article::active()->where('show_on_main',1)->latest()->limit(3)->get();
		$firstScreen = $pageComponents->getComponents(PageComponents::SLUG_HOME_FIRST_SCREEN);
		$territory = $pageComponents->getComponents(PageComponents::SLUG_HOME_TERRITORY);
		$advantages = Advantage::active()
			->with(['cardImage', 'imageSmall'])
			->latest()
			->limit(6)
			->get();
		
		$realtyTypes = RealtyType::active()
			->with(['smallImage', 'customAttributeRelation'])
			->orderBy('order')
			->get();
		$variants = $pageComponents->getComponents(PageComponents::SLUG_HOME_VARIANTS);
		$story = Story::with([
			'image',
			'houseType.realityTypes.image',
			'houseType.realityTypes.customAttributeRelation',
		])->latest()->first();
		$service = $pageComponents->getComponents(PageComponents::SLUG_HOME_SERVICE);
		$aboutDeveloper = $pageComponents->getComponents(PageComponents::SLUG_HOME_ABOUT_DEVELOPER);
		
		return $this->view('index2024.home.index', compact('fsArticles', 'firstScreen', 'territory', 'advantages', 'realtyTypes', 'variants', 'story', 'service', 'aboutDeveloper'));
    }
}
