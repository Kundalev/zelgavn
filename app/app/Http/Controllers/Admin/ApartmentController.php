<?php

namespace App\Http\Controllers\Admin;

use App\Models\Floor;
use App\Models\Apartment;
use App\Models\ApartmentType;
use App\Models\ApartmentExtra;
use App\Models\ApartmentDecoration;
use App\Models\WindowView;
use App\Models\PurchaseTerm;
use App\Models\Finishing;
use Illuminate\Http\Request;

class ApartmentController extends Controller
{
	 protected function getModel()
    {
        return Apartment::class;
    }
    
	protected function getFormViewData(Request $request, $model)
	{
		$apartmentExtras = ApartmentExtra::query()->pluck('title', 'id')->toArray();
		$apartmentTypes = ApartmentType::query()->pluck('title', 'id')->toArray();
		$apartmentDecorations = ApartmentDecoration::query()->pluck('title', 'id')->toArray();
		$purchaseTerms = PurchaseTerm::query()->pluck('title', 'id')->toArray();
        $windowViews = WindowView::query()->pluck('title', 'id')->toArray();
		$finishings = Finishing::get();
		
		return array_merge(
			parent::getFormViewData($request, $model),
			[
				'apartmentExtras' => $apartmentExtras,
				'apartmentTypes' => $apartmentTypes,
				'apartmentDecorations' => $apartmentDecorations,
				'purchaseTerms' => $purchaseTerms,
				'finishings' => $finishings,
                'windowViews' => $windowViews,
			]
		);
	}
    
    public function form(Request $request, $floor_id = null, $apartment_id = null)
    {
        $model = $this->getModelInstance($apartment_id);
        $model->floor_id = $floor_id;
	
        return view($this->getFormViewPath(), $this->getFormViewData($request, $model));
    }

	public function store(Request $request, $floor_id = null, $apartment_id = null)
	{
		$model = $this->getModelInstance($apartment_id);
		$this->validateStore($request, $model);
		$model->floor_id = $floor_id;

		$model = $this->save($request, $model);
		
		return $this->actionsAfterSave($request, $model);
	}
	
	public function delete(Request $request, $floor_id = null, $apartment_id = null)
    {
        $model = $this->getModelInstance($apartment_id);
        if(!$model || $model->floor_id != $floor_id) return response()->json(['result' => 0,'message' => 'Квартира не найдена, или неверный floor_id']);
		
        $this->deleteActions($request, $model);
        
        return $this->actionsAfterDelete($request);
    }
    
     protected function save(Request $request, $model)
    {
        $model = parent::save($request, $model);
        $model->syncImages($request->input('images', []));
        
        $model->apartmentExtras()->sync($request->input('apartmentExtras'));
        $model->apartmentTypes()->sync($request->input('apartmentTypes'));
        $model->apartmentDecorations()->sync($request->input('apartmentDecorations'));
        $model->purchaseTerms()->sync($request->input('purchaseTerms'));
        $model->finishings()->sync($request->input('finishings'));

        return $model;
    }
    
     protected function getStoreValidationRules(Request $request, $model)
    {
        $rules = [];

        return $rules;
    }
    
    public function fast(Request $request, $floor_id = null, $apartment_id = null)
    {
        $model = $this->getModelInstance($apartment_id);
        if(!$model || $model->floor_id != $floor_id) return response()->json(['result' => 0,'message' => 'Квартира не найдена, или неверный floor_id']);
		
        $model = $this->fastActions($request, $model);
        return $this->actionsAfterFast($request, $model);
    }

}

