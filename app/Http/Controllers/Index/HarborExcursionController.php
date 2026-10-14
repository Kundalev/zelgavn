<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\Sliders\HarborExcursionGalleryOffer;
use App\Models\Sliders\HarborExcursionGallerySlider;
use App\Models\Sliders\HarborExcursionSlider;
use App\Models\Sliders\HarborExcursionIconSlider;
use App\Models\Sliders\HarborExcursionSinglePhotoSlider;
use App\Services\PageComponents;

class HarborExcursionController extends Controller
{
    public function index(PageComponents $pageComponents)
    {
        $slides = HarborExcursionSlider::all();
        $cards = HarborExcursionGallerySlider::all();
        $offers = HarborExcursionGalleryOffer::all();
        $icons = HarborExcursionIconSlider::all();
        $singlePhotoSliders = HarborExcursionSinglePhotoSlider::all(); 
        
        $article = $pageComponents->getComponents(PageComponents::SLUG_HARBOR_EXCURSION_TEXT);

        return $this->view('index2024.pages.harbor_excursion', compact('slides', 'cards', 'offers', 'icons', 'article', 'singlePhotoSliders'), [], true);
    }
}
