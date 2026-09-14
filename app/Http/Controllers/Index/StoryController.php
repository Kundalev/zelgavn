<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\Story;
use Illuminate\Http\Request;

class StoryController extends Controller
{
	protected $perPage = 6;

	public function index()
	{
		$articles = Story::query()->latest()->paginate($this->perPage);
		
		if (request()->ajax()) return $this->ajaxLoad($articles);
	
		return $this->view('index2024.stories.index', compact('articles'));
	}

	public function ajaxLoad($articles)
	{
		return response()->json([
			'next_url' => $articles->nextPageUrl(),
			'html' => view('index2024.stories.list', compact('articles'))->render(),
		]);
	}

    public function show($slug)
    {
        $article = Story::query()->where('slug', $slug)->firstOrFail();

        return $this->view('index2024.stories.show', compact('article'));
    }
    
    
//    
//    public function more(Request $request)
//    {
//        $articles = Story::query()->latest()->paginate($this->perPage);
//
//        return [
//            'view' => view('index.components.stories-items', compact('articles'))->render(),
//            'is_more' =>  $articles->currentPage() < $articles->lastPage(),
//        ];
//    }
//    
//    public function show($slug)
//    {
//        $article = Story::query()->where('slug', $slug)->firstOrFail();
//
//        return $this->view('index.stories.show', compact('article'));
//    }
}
