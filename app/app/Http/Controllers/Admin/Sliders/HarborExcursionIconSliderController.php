<?php

namespace App\Http\Controllers\Admin\Sliders;

use App\Http\Controllers\Controller;
use App\Models\Sliders\HarborExcursionIconSlider;
use Illuminate\Http\Request;

class HarborExcursionIconSliderController extends Controller
{
    public function store(Request $request)
    {
        $sliders = $request->input('icon_slider', []);

        $ids = [];

        foreach ($sliders as $sliderData) {
            $id = array_get($sliderData, 'id');

            $iconSlider = HarborExcursionIconSlider::query()->firstOrCreate(['id' => $id]);

            $ids[] = $iconSlider->id;

            $iconSlider->saveCustomAttributes(array_get($sliderData, 'custom_attributes', []));
            $iconSlider->syncImages(array_get($sliderData, 'images', []));
        }

        HarborExcursionIconSlider::query()->whereNotIn('id', $ids)->delete();

        return [
            'result' => 'success',
        ];
    }
}