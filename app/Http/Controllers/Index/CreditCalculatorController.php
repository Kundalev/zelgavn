<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\Credit;
use App\Models\Bank;


class CreditCalculatorController extends Controller
{
	public function index()
	{
		$credits = Credit::with('bank')->orderBy('order', 'asc')->get();
		return view('index2024.credit-calculator.index', compact('credits'));
	}
}
