<?php

namespace App\Http\Controllers\Admin\Sliders;

use App\Http\Controllers\Controller;
use App\Models\Sliders\HarborExcursionSinglePhotoSlider;
use Illuminate\Http\Request;

class HarborExcursionSinglePhotoSliderController extends Controller
{
    public function store(Request $request)
    {
        $sliders = $request->input('single_photo_slider', []);

        $ids = [];

        foreach ($sliders as $sliderData) {
            $id = array_get($sliderData, 'id');

            $photoSlider = HarborExcursionSinglePhotoSlider::query()->firstOrCreate(['id' => $id]);

            $ids[] = $photoSlider->id;

            $photoSlider->syncImages(array_get($sliderData, 'images', []));
        }

        HarborExcursionSinglePhotoSlider::query()->whereNotIn('id', $ids)->delete();

        return [
            'result' => 'success',
        ];
    }
}