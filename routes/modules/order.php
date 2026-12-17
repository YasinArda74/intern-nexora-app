<?php

use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::controller(OrderController::class)
    ->middleware(['auth', 'verified'])
    ->prefix('siparislerim')
    ->as('orders.')
    ->group(function () {
        Route::post('/', 'store')->name('store');
        Route::get('{order}', 'show')->name('show');
        Route::patch('{order}/iptal', 'cancel')->name('cancel');
    });
