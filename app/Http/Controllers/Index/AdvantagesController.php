<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\Advantage;
use Illuminate\Http\Request;

class AdvantagesController extends Controller
{
	protected $perPage = 6;

    public function index()
    {
        $articles = Advantage::query()->latest()->paginate($this->perPage);
		dd('в разработке');
        return $this->view('index.advantages.index', compact('articles'));
    }

//    public function more(Request $request)
//    {
//        $articles = Story::query()->latest()->paginate($this->perPage);
//		
//        return [
//            'view' => view('index.components.stories-items', compact('articles'))->render(),
//            'is_more' =>  $articles->currentPage() < $articles->lastPage(),
//        ];
//    }
    
    public function show($slug)
    {
        $article = Advantage::query()->where('slug', $slug)->firstOrFail();
        return $this->view('index2024.advantages.show', compact('article'));
    }
}
