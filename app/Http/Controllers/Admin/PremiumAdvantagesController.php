<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Controller as BaseController;
use App\Models\PremiumAdvantages;
use Illuminate\Http\Request;

class PremiumAdvantagesController extends BaseController
{
    protected $canAdd = true;
    protected $canEdit = true;
    protected $canDelete = true;
    protected $paginateIndex = true;
    protected $defaultOrderColumn = 'id';
    protected $defaultOrderDirection = 'desc';
    
    protected function getModel()
    {
        return PremiumAdvantages::class;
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
        $model->syncImages($request->input('images', []));
        
        return $model;
    }
}