<?php

namespace App\Http\Controllers\Admin;

use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\HousType;

class StoryController extends Controller
{
    protected function getModel()
    {
        return Story::class;
    }

    protected function getStoreValidationRules(Request $request, $model)
    {
        return [
            'title' => 'required',
            'content' => 'required',
            'slug' => Rule::unique('stories')->ignoreModel($model),
        ];
    }

	protected function getFormViewData(Request $request, $model)
    {
		$houseTypes = HousType::orderBy('title', 'ASC')->get();
			
		$list = [0 => '---'] + $houseTypes->keyBy('id')->pluck('title', 'id')->toArray();
		
        return array_merge(
            parent::getFormViewData($request, $model),
            [
                'houseTypesList' => $list,
            ]
        );
    }

    
    protected function save(Request $request, $model)
    {
        $model = parent::save($request, $model);
        $model->syncImages($request->input('images', []));

        return $model;
    }
}

