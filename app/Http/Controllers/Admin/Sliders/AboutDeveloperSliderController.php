<?php

namespace App\Http\Controllers\Admin\Sliders;

use App\Http\Controllers\Controller;
use App\Models\Sliders\AboutDeveloperSlider;
use Illuminate\Http\Request;

class AboutDeveloperSliderController extends Controller
{
    public function store(Request $request)
    {
        $sliders = $request->input('slider', []);

        $ids = [];

        foreach ($sliders as $sliderData) {
            $id = array_get($sliderData, 'id');

            $homeSlider = AboutDeveloperSlider::query()->firstOrCreate(['id' => $id]);

            $ids[] = $homeSlider->id;

            $homeSlider->saveCustomAttributes(array_get($sliderData, 'custom_attributes', []));
            $homeSlider->syncImages(array_get($sliderData, 'images', []));
        }

        AboutDeveloperSlider::query()->whereNotIn('id', $ids)->delete();

        return array_merge([
            'result' => 'success',
        ]);
    }
}
