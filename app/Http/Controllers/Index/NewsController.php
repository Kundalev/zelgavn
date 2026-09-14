<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Tag;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    protected $perPage = 9;

    public function index()
    {
    	$query = Article::query()->where('is_disabled',0);
    	if($tagId = request()->input('tag_id')){
    		$query->whereHas('tag', function ($q) use ($tagId){
    			$q->where('tags.id', $tagId);
    		});
    	}

        $articles = $query->latest('date')->paginate($this->perPage);


		if (request()->ajax()) return $this->ajaxLoad($articles);

		$tags = Tag::get();
        return $this->view('index2024.news.index', compact('articles', 'tags'));
    }


	public function ajaxLoad($articles)
	{
		return response()->json([
			'next_url' => $articles->nextPageUrl(),
			'html' => view('index2024.news.list', compact('articles'))->render(),
		]);
	}

    public function show($slug)
    {
        $article = Article::query()->where([['is_disabled',0],['slug', $slug]])->firstOrFail();

        return $this->view('index2024.news.show', compact('article'));
    }
}
