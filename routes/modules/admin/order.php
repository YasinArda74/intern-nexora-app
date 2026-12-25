<?php

use App\Http\Controllers\AdminOrderController;
use Illuminate\Support\Facades\Route;

Route::controller(AdminOrderController::class)
    ->prefix('orders')
    ->as('orders.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('{order}', 'show')->name('show');
        Route::put('{order}/status', 'updateStatus')->name('status.update');
    });
