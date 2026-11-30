<?php
use App\Http\Controllers\Index\ConsentWithdrawalController;
use Illuminate\Support\Facades\Route;
Route::post("/personal-data/withdraw-consent",[ConsentWithdrawalController::class,"store"])
    ->middleware("throttle:5,10,consent-withdrawal:")->name("personal-data.withdraw");
