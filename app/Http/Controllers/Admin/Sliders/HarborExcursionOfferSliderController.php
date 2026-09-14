<?php

namespace App\Http\Controllers\Admin\Sliders;

use App\Http\Controllers\Controller;
use App\Models\Sliders\HarborExcursionOfferSlider;
use Illuminate\Http\Request;

class HarborExcursionGalleryOfferController extends Controller
{
    public function store(Request $request)
    {
        $sliders = $request->input('offer_slider', []);

        $ids = [];

        foreach ($sliders as $sliderData) {
            $id = array_get($sliderData, 'id');

            $offerSlider = HarborExcursionOfferSlider::query()->firstOrCreate(['id' => $id]);

            $ids[] = $gallerySlider->id;

            $offerSlider->saveCustomAttributes(array_get($sliderData, 'custom_attributes', []));
            $offerSlider->syncImages(array_get($sliderData, 'images', []));
        }

        HarborExcursionOfferSlider::query()->whereNotIn('id', $ids)->delete();

        return array_merge([
            'result' => 'success',
        ]);
    }
}