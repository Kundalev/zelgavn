<?php

namespace App\Http\Controllers\Admin;

use App\Models\Parking;
use Illuminate\Http\Request;

class ParkingController extends Controller
{
	protected function getModel()
	{
		return Parking::class;
	}
	
	protected function getStoreValidationRules(Request $request, $model)
	{
		return [
			'title' => 'required',
//			'square_value' => 'numeric',
		];
	}

	protected function save(Request $request, $model)
	{
		$model = parent::save($request, $model);
		$model->syncImages($request->input('images', []));

		return $model;
	}
}