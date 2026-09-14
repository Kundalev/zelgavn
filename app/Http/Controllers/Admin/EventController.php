<?php

namespace App\Http\Controllers\Admin;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

use App\Models\Article;
use App\Models\HousType;

class EventController extends Controller
{
    protected function getModel()
    {
        return Event::class;
    }

    protected function getFormViewData(Request $request, $model)
    {
        $data = parent::getFormViewData($request, $model);

        $data['houses'] = HousType::orderBy('created_at')->where('is_disabled', false)->pluck('title', 'id')->toArray();
        $data['articles'] = Article::orderBy('created_at')->where('is_disabled', false)->pluck('title', 'id')->toArray();

        return $data;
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
