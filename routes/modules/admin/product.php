<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::controller(ProductController::class)
    ->prefix('products')
    ->as('products.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('/create', 'store')->name('store');
        Route::get('{product}/edit', 'edit')->name('edit');
        Route::put('{product}/update', 'update')->name('update');
        Route::delete('{product}/delete', 'destroy')->name('destroy');
        Route::delete('{product}/media/{media}', 'destroyMedia')->name('media.destroy');
    });
