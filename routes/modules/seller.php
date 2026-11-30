<?php

use App\Http\Controllers\SellerApplicationController;
use Illuminate\Support\Facades\Route;

Route::controller(SellerApplicationController::class)
    ->middleware('auth')
    ->prefix('satici-ol')
    ->as('seller-application.')
    ->group(function () {
        Route::get('/', 'create')->name('create');
        Route::post('/', 'store')->name('store');
    });
