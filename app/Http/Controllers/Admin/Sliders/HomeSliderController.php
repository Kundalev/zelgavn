<?php

namespace App\Http\Controllers\Admin\Sliders;

use App\Http\Controllers\Admin\Controller;
use App\Models\Sliders\HomeSlider;
use Illuminate\Http\Request;

class HomeSliderController extends Controller
{
    protected function getModel()
    {
        return HomeSlider::class;
    }

    public function edit()
    {
        $sliders = HomeSlider::all();

        $sectionPath = 'sections.sliders.' . HomeSlider::TYPE;

        return view("admin.sliders." .  HomeSlider::TYPE . ".form", compact('sliders', 'sectionPath'));
    }

    public function store(Request $request, $model = null)
    {
        $sliders = $request->input('slider', []);

        $ids = [];

        foreach ($sliders as $sliderData) {
            $id = array_get($sliderData, 'id');

            $homeSlider = HomeSlider::query()->firstOrCreate(['id' => $id]);

            $ids[] = $homeSlider->id;

            $homeSlider->saveCustomAttributes(array_get($sliderData, 'custom_attributes', []));
            $homeSlider->syncImages(array_get($sliderData, 'images', []));
            $homeSlider->syncImages(array_get($sliderData, 'images1366', []));
            $homeSlider->syncImages(array_get($sliderData, 'images900', []));
            $homeSlider->syncImages(array_get($sliderData, 'images360', []));
        }

        HomeSlider::query()->whereNotIn('id', $ids)->delete();

        return array_merge([
            'result' => 'success',
        ]);
    }
}
