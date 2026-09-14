<?php

namespace App\Http\Controllers\Admin;

use App\Models\Credit;
use App\Services\CustomAttributesService;
use App\Services\PageComponents;
use Illuminate\Http\Request;

class CreditController extends Controller
{

    protected $canOrder = true;

    protected $defaultOrderColumn = 'order';
    protected $defaultOrderDirection = 'asc';

    protected function getModel()
    {
        return Credit::class;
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

