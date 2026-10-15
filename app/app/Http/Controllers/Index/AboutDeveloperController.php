<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\Sliders\AboutDeveloperSlider;
use App\Services\PageComponents;

class AboutDeveloperController extends Controller
{
    public function index(PageComponents $pageComponents)
    {
        $slides = AboutDeveloperSlider::all();
        $article = $pageComponents->getComponents(PageComponents::SLUG_ABOUT_DEVELOPER);
        $aboutDeveloper = $pageComponents->getComponents(PageComponents::SLUG_HOME_ABOUT_DEVELOPER);

//        return $this->view('index2024.pages.about_developer', compact('slides', 'article', 'aboutDeveloper'), [], true);
        return $this->view('index2024.pages.about_developer', compact('slides', 'article', 'aboutDeveloper'));
    }
}
