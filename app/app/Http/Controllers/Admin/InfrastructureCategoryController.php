<?php

namespace App\Http\Controllers\Admin;

use App\Models\InfrastructureCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InfrastructureCategoryController extends Controller
{
	protected $canOrder = true;
	
    protected function getModel()
    {
        return InfrastructureCategory::class;
    }

    protected function save(Request $request, $model)
	{
		$model = parent::save($request, $model);
		$model->syncImages($request->input('images', []));

		return $model;
	}

}

