<?php

use App\Http\Controllers\BrandController;
use Illuminate\Support\Facades\Route;

Route::controller(BrandController::class)
    ->prefix('brands')
    ->as('brands.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('/create', 'store')->name('store');
        Route::get('{brand}/edit', 'edit')->name('edit');
        Route::put('{brand}/update', 'update')->name('update');
        Route::delete('{brand}/delete', 'destroy')->name('destroy');
        Route::post('import', 'import')->name('import');
        Route::get('download/template', 'downloadImportTemplate')->name('download.sample_excel');
    });
