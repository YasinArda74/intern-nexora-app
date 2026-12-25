<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::controller(CategoryController::class)
    ->prefix('categories')
    ->as('categories.')
    ->group(function () {
        Route::get('/', 'getIndex')->name('index');

        Route::get('create', 'getCreate')->name('create');
        Route::post('create', 'postCreate')->name('store');

        Route::post('import', 'importCategories')->name('import');
        Route::get('download/template', 'downloadCategoryImportTemplate')->name('download.sample_excel');

        Route::get('{category}/edit', 'getDetail')->name('detail');
        Route::put('{category}/update', 'putUpdate')->name('update');

        Route::delete('{category}/delete', 'getDelete')->name('delete');
    });
