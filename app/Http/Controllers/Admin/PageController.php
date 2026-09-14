<?php

namespace App\Http\Controllers\Admin;

use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    protected function getModel()
    {
        return Page::class;
    }

    protected function prepareQueryForIndex($query, Request $request)
    {
        return $query->notComponents();
    }

    protected function save(Request $request, $model)
    {
        $model = parent::save($request, $model);
        $model->syncImages($request->input('images', []));

        return $model;
    }
}
