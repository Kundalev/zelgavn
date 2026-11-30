<?php

namespace App\Http\Controllers\Admin;

use App\Models\HousType;
use App\Models\Feature;
use App\Models\Parking;
use App\Models\PurchaseTerm;
use Illuminate\Http\Request;

class HousTypeController extends Controller
{
	protected $canOrder = true;
		
    protected function getModel()
    {
        return HousType::class;
    }

    protected function getFormViewData(Request $request, $model)
    {
        $features = Feature::query()->pluck('title', 'id')->toArray();
        $parkings = Parking::query()->orderBy('title', 'asc')->pluck('title', 'id')->toArray();
		
        return array_merge(
            parent::getFormViewData($request, $model),
            [
                'features' => $features,
                'parkings' => $parkings,
            ]
        );
    }

    protected function getStoreValidationRules(Request $request, $model)
    {
        return [
            'title' => 'required',
            'square_value' => 'numeric',
            // delivery dates: quarter 1-4 + year, both or neither
            'custom_attributes.finish_quarter' => 'nullable|integer|between:1,4|required_with:custom_attributes.finish_year',
            'custom_attributes.finish_year' => 'nullable|integer|between:2000,2100|required_with:custom_attributes.finish_quarter',
            'custom_attributes.complete_quarter' => 'nullable|integer|between:1,4|required_with:custom_attributes.complete_year',
            'custom_attributes.complete_year' => 'nullable|integer|between:2000,2100|required_with:custom_attributes.complete_quarter',
        ];
    }

    protected function validateStore(Request $request, $model)
    {
        $names = is_array(__('labels')) ? __('labels') : [];
        $names['custom_attributes.finish_quarter'] = 'Дата сдачи дома: квартал';
        $names['custom_attributes.finish_year'] = 'Дата сдачи дома: год';
        $names['custom_attributes.complete_quarter'] = 'Срок сдачи: квартал';
        $names['custom_attributes.complete_year'] = 'Срок сдачи: год';
        return $this->validate($request, $this->getStoreValidationRules($request, $model), [], $names);
    }

    protected function save(Request $request, $model)
    {
        $schemas = $request->input('schema', []);

        $model = parent::save($request, $model);

        $model->features()->sync($request->input('features'));

        if ($request->input('delete_video') == 1) {
            if ($model->file) {
                $model->file->delete();
            }
        }
        if ($request->hasFile('file')) {
            if ($model->file) {
                $model->file->delete();
            }
            $model->setFileAttribute($request->file('file'));
        }

        $ids = [];

        foreach ($schemas as $schemaData) {
            $id = array_get($schemaData, 'id');

            $homeSlider = $model->schemas()->firstOrCreate(['id' => $id]);
            $ids[] = $homeSlider->id;

            $homeSlider->saveCustomAttributes(array_get($schemaData, 'custom_attributes', []));
            $homeSlider->syncImages(array_get($schemaData, 'images', []));
            $homeSlider->syncImages(array_get($schemaData, 'svg_image', []));
        }

        $model->schemas()->whereNotIn('id', $ids)->delete();

        $model->syncImages($request->input('images', []));

        return $model;
    }
    
    //список на разводящей
    protected function addIndexViewModelFilters($query, &$toAppends){
        if (request()->has('q') && $term = request()->input('q')) {
            $query->where(function($q) use ($term) {
                $q->where('title', 'LIKE', '%' . $term . '%')->orWhere('slug', 'LIKE', '%' . $term . '%');
            });
            $toAppends['term'] = $term;
        }
    }
}