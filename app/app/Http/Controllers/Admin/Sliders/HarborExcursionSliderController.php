<?php

namespace App\Http\Controllers\Admin\Sliders;

use App\Http\Controllers\Controller;
use App\Models\Sliders\HarborExcursionSlider;
use Illuminate\Http\Request;

class HarborExcursionSliderController extends Controller
{
    public function store(Request $request)
    {
        $sliders = $request->input('slider', []);

        $ids = [];

        foreach ($sliders as $sliderData) {
            $id = array_get($sliderData, 'id');

            $harborSlider = HarborExcursionSlider::query()->firstOrCreate(['id' => $id]);

            $ids[] = $harborSlider->id;

            $harborSlider->saveCustomAttributes(array_get($sliderData, 'custom_attributes', []));
            $harborSlider->syncImages(array_get($sliderData, 'images', []));
        }

        HarborExcursionSlider::query()->whereNotIn('id', $ids)->delete();

        return array_merge([
            'result' => 'success',
        ]);
    }
}