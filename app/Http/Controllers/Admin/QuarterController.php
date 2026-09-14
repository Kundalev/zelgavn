<?php

namespace App\Http\Controllers\Admin;

use App\Models\Quarter;
use App\Models\HousType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuarterController extends Controller
{
    protected function getModel()
    {
        return Quarter::class;
    }

    protected function getFormViewData(Request $request, $model)
    {
        return array_merge(
            parent::getFormViewData($request, $model),
            [
                'houseTypes' => HousType::query()->pluck('title', 'id')->toArray(),
            ]
        );
    }

    protected function save(Request $request, $model)
    {
        $model = parent::save($request, $model);
        $model->houseTypes()->sync($request->input('houseTypes', []));
        $model->syncImages($request->input('images', []));
        return $model;
    }
}