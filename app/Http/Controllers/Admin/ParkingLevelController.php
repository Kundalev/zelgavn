<?php

namespace App\Http\Controllers\Admin;

use App\Models\ParkingLevel;
use Illuminate\Http\Request;

class ParkingLevelController extends Controller
{
	
	protected function getModel()
	{
		return ParkingLevel::class;
	}
	
	public function form(Request $request, $parking_id = null, $level_id = null)
    {
        $model = $this->getModelInstance($level_id);
        $model->parking_id = $parking_id;

        return view($this->getFormViewPath(), $this->getFormViewData($request, $model));
    }

	public function store(Request $request, $parking_id = null, $level_id = null)
	{
		$model = $this->getModelInstance($level_id);
		$this->validateStore($request, $model);
		$model->parking_id = $parking_id;

		$model = $this->save($request, $model);
		
		return $this->actionsAfterSave($request, $model);
	}
	
	public function delete(Request $request, $parking_id = null, $level_id = null)
    {
        $model = $this->getModelInstance($level_id);
        if(!$model || $model->parking_id != $parking_id) return response()->json(['result' => 0,'message' => 'Уровень не найден, или неверный parking_id']);
		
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
}