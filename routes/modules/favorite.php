<?php

use App\Http\Controllers\FavoriteController;
use Illuminate\Support\Facades\Route;

Route::controller(FavoriteController::class)
    ->middleware('auth')
    ->prefix('favorites')
    ->as('favorites.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('{product}', 'store')->name('store');
        Route::delete('{product}', 'destroy')->name('destroy');
    });
