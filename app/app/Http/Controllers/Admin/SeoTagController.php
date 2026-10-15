<?php

namespace App\Http\Controllers\Admin;

use App\Models\Article;
use App\Models\SeoTag;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SeoTagController extends Controller
{
    protected function getModel()
    {
        return SeoTag::class;
    }

    protected function prepareQueryForIndex($query, Request $request)
    {
        return $query->where('url', '!=', '')->where('url', '!=', null);
    }

    protected function getStoreValidationRules(Request $request, $model)
    {
        return [
            'url' => 'required',
        ];
    }
}

