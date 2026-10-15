<?php

namespace App\Http\Controllers\Admin;

use App\Models\HousType;
use App\Models\RealtyType;
use App\Models\PurchaseTerm;
use Illuminate\Http\Request;

class RealtyTypeController extends Controller
{
    protected $canAdd = true;
    protected $canDelete = false;
	protected $canOrder = true;

    protected function getModel()
    {
        return RealtyType::class;
    }

    protected function getFormViewData(Request $request, $model)
    {
        $housTypes = HousType::query()->pluck('title', 'id')->toArray();
		$purchaseTerms = PurchaseTerm::query()->pluck('title', 'id')->toArray();

        return array_merge(
            parent::getFormViewData($request, $model),
            [
                'housTypes' => $housTypes,
				'purchaseTerms' => $purchaseTerms,
            ]
        );
    }

    protected function getStoreValidationRules(Request $request, $model)
    {
        return [
            'title' => 'required',
        ];
    }

    protected function save(Request $request, $model)
    {
        $model = parent::save($request, $model);

        $model->housTypes()->sync($request->input('housTypes'));

        $model->syncImages($request->input('images', []));
        if($request->file('file')){
            $model->setFileAttribute($request->file('file'));
        }

        $model->purchaseTerms()->sync($request->input('purchaseTerms'));
                    
        return $model;
    }
}
