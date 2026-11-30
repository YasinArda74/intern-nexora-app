<?php

use App\Http\Controllers\SellerController;
use Illuminate\Support\Facades\Route;

Route::controller(SellerController::class)
    ->prefix('sellers')
    ->as('sellers.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('{seller}', 'show')->name('show');
        Route::put('{seller}/status', 'updateStatus')->name('status.update');
    });
