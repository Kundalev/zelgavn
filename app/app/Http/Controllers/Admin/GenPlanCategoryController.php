<?php

namespace App\Http\Controllers\Admin;

use App\Models\GenPlanCategory;
use App\Models\GenPlanObject;
use App\Models\HousType;
use Illuminate\Http\Request;

class GenPlanCategoryController extends Controller
{
    protected function getModel()
    {
        return GenPlanCategory::class;
    }

    protected function getStoreValidationRules(Request $request, $model)
    {
        return [
            'title' => 'required',
        ];
    }
}

