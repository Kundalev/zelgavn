<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;

use App\Models\Parking;
use App\Models\PurchaseTerm;
use App\Models\RealtyType;

class ParkingController extends Controller
{

    public function index(){
		$realtyType = RealtyType::where('id', 16)->firstOrFail();
		$parkings = Parking::where('is_disabled',0)->get();
		
		$purchaseTerms = PurchaseTerm::query()->where('is_disabled',0)->oldest('order')->get();
		
		return $this->view('index.parkings.index', compact('parkings', 'purchaseTerms', 'realtyType'));
	}
    
    public function show($slug)
    {
		$purchaseTerms = PurchaseTerm::query()->where('is_disabled',0)->oldest('order')->get();
		$parking = Parking::query()->where([['slug', $slug],['is_disabled',0]])->firstOrFail();
		
		return $this->view('index.parkings.show', compact('parking', 'purchaseTerms'));
    }
}
