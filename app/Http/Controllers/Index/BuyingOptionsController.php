<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\Credit;

class BuyingOptionsController extends Controller
{
	public function index(){
		$credits = Credit::with('bank')->get();
		return $this->view('index2024.purchase.index', compact('credits'));
	}
}
