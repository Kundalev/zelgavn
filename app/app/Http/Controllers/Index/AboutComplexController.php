<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Services\PageComponents;

class AboutComplexController extends Controller
{
    public function index(PageComponents $pageComponents)
    {
        $pageComponents->loadKeys([
            PageComponents::SLUG_ABOUT_COMPLEX_BENEFITS,
            PageComponents::SLUG_ABOUT_COMPLEX_QUOTES,
            PageComponents::SLUG_ABOUT_COMPLEX,
			PageComponents::SLUG_ABOUT_COMPLEX_GENPLAN,
		]);

        $componentBenefits = $pageComponents->getComponents(PageComponents::SLUG_ABOUT_COMPLEX_BENEFITS);
        $componentQuotes = $pageComponents->getComponents(PageComponents::SLUG_ABOUT_COMPLEX_QUOTES);
		$componentMain = $pageComponents->getComponents(PageComponents::SLUG_ABOUT_COMPLEX);
		$componentGenplan = $pageComponents->getComponents(PageComponents::SLUG_ABOUT_COMPLEX_GENPLAN);
//		dd($componentGenplan->getImagesSizes());

//		return $this->view('index.about-complex.index', compact('componentBenefits', 'componentQuotes', 'componentMain','componentGenplan'), [], true);
		return $this->view('index.about-complex.index', compact('componentBenefits', 'componentQuotes', 'componentMain','componentGenplan'));
    }
}
