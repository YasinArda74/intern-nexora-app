<?php

use App\Http\Controllers\AddressController;
use Illuminate\Support\Facades\Route;

Route::controller(AddressController::class)
    ->middleware('auth')
    ->prefix('adreslerim')
    ->as('addresses.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('ekle', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('{address}/duzenle', 'edit')->name('edit');
        Route::put('{address}', 'update')->name('update');
        Route::delete('{address}', 'destroy')->name('destroy');
    });
