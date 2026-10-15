<?php

namespace App\Http\Controllers\Admin;

use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TagController extends Controller
{
    protected function getModel()
    {
        return Tag::class;
    }

//    protected function getStoreValidationRules(Request $request, $model)
//    {
//        return [
//            'title' => 'required',
//            'content' => 'required',
//            'slug' => Rule::unique('stories')->ignoreModel($model),
//        ];
//    }
//
//    protected function save(Request $request, $model)
//    {
//        $model = parent::save($request, $model);
//        $model->syncImages($request->input('images', []));
//
//        return $model;
//    }
}

