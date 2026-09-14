<?php

namespace App\Http\Controllers\Admin;

use App\Models\Bank;
use App\Services\CustomAttributesService;
use App\Services\PageComponents;
use Illuminate\Http\Request;

class BankController extends Controller
{
    protected function getModel()
    {
        return Bank::class;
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

