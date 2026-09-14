<?php

namespace App\Http\Controllers\Admin;

use App\Models\GenPlanObject;
use App\Models\HousType;
use App\Services\SelectService;
use Illuminate\Http\Request;

class GenPlanObjectController extends Controller
{
    protected function getModel()
    {
        return GenPlanObject::class;
    }

    protected function getFormViewData(Request $request, $model)
    {
        $selectService = resolve(SelectService::class);

        return array_merge(
            parent::getFormViewData($request, $model),
            [
                'genPlanCategories' => $selectService->genPlanCategories(),
            ]
        );
    }

    protected function getStoreValidationRules(Request $request, $model)
    {
        return [
            'title' => 'required',
            'square_value' => 'numeric',
            'gen_plan_category_id' => 'required|numeric',
        ];
    }

    protected function save(Request $request, $model)
    {
        $schemas = $request->input('schema', []);

        $model = parent::save($request, $model);

        $ids = [];

        foreach ($schemas as $schemaData) {
            $id = array_get($schemaData, 'id');

            $homeSlider = $model->schemas()->firstOrCreate(['id' => $id]);

            $ids[] = $homeSlider->id;

            $homeSlider->saveCustomAttributes(array_get($schemaData, 'custom_attributes', []));
            $homeSlider->syncImages(array_get($schemaData, 'images', []));
        }

        $model->schemas()->whereNotIn('id', $ids)->delete();

        $model->syncImages($request->input('images', []));

        return $model;
    }
}

