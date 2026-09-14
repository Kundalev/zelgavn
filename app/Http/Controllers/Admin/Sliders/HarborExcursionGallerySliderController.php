<?php

namespace App\Http\Controllers\Admin\Sliders;

use App\Http\Controllers\Controller;
use App\Models\Sliders\HarborExcursionGallerySlider;
use Illuminate\Http\Request;

class HarborExcursionGallerySliderController extends Controller
{
    public function store(Request $request)
    {
        $sliders = $request->input('gallery_slider', []);

        $ids = [];

        foreach ($sliders as $sliderData) {
            $id = array_get($sliderData, 'id');

            $gallerySlider = HarborExcursionGallerySlider::query()->firstOrCreate(['id' => $id]);

            $ids[] = $gallerySlider->id;

            $gallerySlider->saveCustomAttributes(array_get($sliderData, 'custom_attributes', []));
            $gallerySlider->syncImages(array_get($sliderData, 'images', []));
        }

        HarborExcursionGallerySlider::query()->whereNotIn('id', $ids)->delete();

        return array_merge([
            'result' => 'success',
        ]);
    }
}