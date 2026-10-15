<?php

namespace App\Http\Controllers\Admin;

use App\Models\ParkingLevel;
use App\Models\Carplace;
use Illuminate\Http\Request;

class CarplaceController extends Controller
{
	 protected function getModel()
    {
        return Carplace::class;
    }
    
    public function form(Request $request, $parking_level_id = null, $carplace_id = null)
    {
        $model = $this->getModelInstance($carplace_id);
        $model->parking_level_id = $parking_level_id;
	
        return view($this->getFormViewPath(), $this->getFormViewData($request, $model));
    }

	public function store(Request $request, $parking_level_id = null, $carplace_id = null)
	{
		$model = $this->getModelInstance($carplace_id);
		$this->validateStore($request, $model);
		$model->parking_level_id = $parking_level_id;

		$model = $this->save($request, $model);
		
		return $this->actionsAfterSave($request, $model);
	}
	
	public function delete(Request $request, $parking_level_id = null, $carplace_id = null)
    {
        $model = $this->getModelInstance($carplace_id);
        if(!$model || $model->parking_level_id != $parking_level_id) return response()->json(['result' => 0,'message' => 'Машиноместо не найдено, или неверный carplace_id']);
		
        $this->deleteActions($request, $model);
        
        return $this->actionsAfterDelete($request);
    }
    
     protected function save(Request $request, $model)
    {
        $model = parent::save($request, $model);
        $model->syncImages($request->input('images', []));

        return $model;
    }
    
     protected function getStoreValidationRules(Request $request, $model)
    {
        $rules = [];

        return $rules;
    }
    
    public function fast(Request $request, $parking_level_id = null, $carplace_id = null)
    {
        $model = $this->getModelInstance($carplace_id);
        if(!$model || $model->parking_level_id != $parking_level_id) return response()->json(['result' => 0,'message' => 'Машиноместо не найдено, или неверный carplace_id']);
		
        $model = $this->fastActions($request, $model);
        return $this->actionsAfterFast($request, $model);
    }

}

