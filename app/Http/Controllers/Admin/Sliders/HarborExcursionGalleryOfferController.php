<?php

namespace App\Http\Controllers\Admin\Sliders;

use App\Http\Controllers\Controller;
use App\Models\Sliders\HarborExcursionGalleryOffer;
use Illuminate\Http\Request;

class HarborExcursionGalleryOfferController extends Controller
{
    public function store(Request $request)
    {
        $sliders = $request->input('gallery_offer_slider', []);

        $ids = [];

        foreach ($sliders as $sliderData) {
            $id = array_get($sliderData, 'id');

            $galleryOfferSlider = HarborExcursionGalleryOffer::query()->firstOrCreate(['id' => $id]);

            $ids[] = $galleryOfferSlider->id;

            $galleryOfferSlider->saveCustomAttributes(array_get($sliderData, 'custom_attributes', []));
            $galleryOfferSlider->syncImages(array_get($sliderData, 'images', []));
        }

        HarborExcursionGalleryOffer::query()->whereNotIn('id', $ids)->delete();

        return array_merge([
            'result' => 'success',
        ]);
    }
}