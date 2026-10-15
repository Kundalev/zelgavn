<?php

namespace App\Http\Controllers\Admin;

use App\Models\InfrastructureItem;
use App\Models\InfrastructureCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InfrastructureItemController extends Controller
{
	protected function getModel()
	{
		return InfrastructureItem::class;
	}
	
	protected function getFormViewData(Request $request, $model)
	{
		$categories = InfrastructureCategory::query()->pluck('title', 'id')->prepend('Нет', '0')->toArray();
		
		return array_merge(
			parent::getFormViewData($request, $model),
			[
				'categories' => $categories
			]
		);
	}
	
	protected function save(Request $request, $model)
	{
		$model = parent::save($request, $model);
		$model->syncImages($request->input('images', []));
		
		return $model;
	}
}

