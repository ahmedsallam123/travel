<?php

use App\Http\Controllers\Vendor\OfferPackageController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;


;

//test
/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "admin" middleware group. Now create something great!
|
*/





        Route::post('payment/callback',[OfferPackageController::class,'paymentCallback']);

