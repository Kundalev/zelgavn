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

		return $this->view(
			'index2024.credit-calculator.index',
			compact('credits'),
			[],
			true
		);
	}
}
