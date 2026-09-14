<?php

namespace App\Http\Controllers\Admin;

use App\Models\Article;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ArticleController extends Controller
{
    protected function getModel()
    {
        return Article::class;
    }

	protected function getFormViewData(Request $request, $model)
	{
		return array_merge(
			parent::getFormViewData($request, $model),
			[
				'tags' => Tag::query()->pluck('title', 'id')->prepend('Нет', '0')->toArray(),
			]
		);
	}
	
    protected function getStoreValidationRules(Request $request, $model)
    {
        return [
            'title' => 'required',
            'main_title' => 'nullable|string|max:90',
//            'content' => 'required',
            'slug' => Rule::unique('articles')->ignoreModel($model),
        ];
    }

    protected function save(Request $request, $model)
    {
        $model = parent::save($request, $model);
        $model->syncImages($request->input('images', []));

        return $model;
    }
    
	//список на разводящей
	protected function addIndexViewModelFilters($query, &$toAppends){
		if (request()->has('q') && $term = request()->input('q')) {
			$query->where(function($q) use ($term) {
				$q->where('title', 'LIKE', '%' . $term . '%')->orWhere('slug', 'LIKE', '%' . $term . '%');
			});
			$toAppends['term'] = $term;
		}
	}

}

