<?php

namespace App\Http\Controllers\Admin;

use App\Models\ApartmentExtra;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApartmentExtraController extends Controller
{
    protected function getModel()
    {
        return ApartmentExtra::class;
    }


	protected function save(Request $request, $model)
	{
		$model = parent::save($request, $model);
		$model->syncImages($request->input('images', []));

		return $model;
	}
}

