<?php

namespace App\Http\Controllers\Admin;

use App\Models\ApartmentType;
use App\Models\PurchaseTerm;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApartmentTypeController extends Controller
{
    protected function getModel()
    {
        return ApartmentType::class;
    }

	protected function getFormViewData(Request $request, $model)
	{
		$purchaseTerms = PurchaseTerm::query()->pluck('title', 'id')->toArray();
	
		return array_merge(
			parent::getFormViewData($request, $model),
			[
				'purchaseTerms' => $purchaseTerms,
			]
		);
	}
    
	protected function save(Request $request, $model)
	{
		$model = parent::save($request, $model);
		$model->syncImages($request->input('images', []));
		
		$model->purchaseTerms()->sync($request->input('purchaseTerms'));

		return $model;
	}
}

