<?php

namespace App\Http\Controllers\Admin;

use App\Models\Floor;
use Illuminate\Http\Request;

class FloorController extends Controller
{
	 protected function getModel()
    {
        return Floor::class;
    }
    
    public function form(Request $request, $hous_type_id = null, $floor_id = null)
    {
        $model = $this->getModelInstance($floor_id);
        $model->hous_type_id = $hous_type_id;

        return view($this->getFormViewPath(), $this->getFormViewData($request, $model));
    }

	public function store(Request $request, $hous_type_id = null, $floor_id = null)
	{
		$model = $this->getModelInstance($floor_id);
		$this->validateStore($request, $model);
		$model->hous_type_id = $hous_type_id;

		$model = $this->save($request, $model);
		
		return $this->actionsAfterSave($request, $model);
	}
	
	public function delete(Request $request, $hous_type_id = null, $floor_id = null)
    {
        $model = $this->getModelInstance($floor_id);
        if(!$model || $model->hous_type_id != $hous_type_id) return response()->json(['result' => 0,'message' => 'Этаж не найден, или неверный hous_type_id']);
		
        $this->deleteActions($request, $model);
        
        return $this->actionsAfterDelete($request);
    }
    
     protected function save(Request $request, $model)
    {
        $model = parent::save($request, $model);
        $model->syncImages($request->input('images', []));

        return $model;
    }
    
    protected function deleteActions(Request $request, $model)
    {
        if ($this->canDelete) {
            app(\App\Services\HousingDeletionService::class)->deleteFloor($model);
        }
    }

     protected function getStoreValidationRules(Request $request, $model)
    {
        $rules = [];

        return $rules;
    }

}

