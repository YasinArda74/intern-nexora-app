<?php

use App\Http\Controllers\SellerApplicationController;
use App\Http\Controllers\SellerProductController;
use Illuminate\Support\Facades\Route;

Route::controller(SellerApplicationController::class)
    ->middleware('auth')
    ->prefix('satici-ol')
    ->as('seller-application.')
    ->group(function () {
        Route::get('/', 'create')->name('create');
        Route::post('/', 'store')->name('store');
    });

Route::controller(SellerProductController::class)
    ->middleware('auth')
    ->prefix('my-store')
    ->as('my-store.products.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('products/create', 'create')->name('create');
        Route::post('products', 'store')->name('store');
        Route::get('products/{product}/edit', 'edit')->name('edit');
        Route::put('products/{product}', 'update')->name('update');
        Route::delete('products/{product}', 'destroy')->name('destroy');
        Route::delete('products/{product}/media/{media}', 'destroyMedia')->name('media.destroy');
    });
