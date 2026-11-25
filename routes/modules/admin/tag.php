<?php

use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

Route::controller(TagController::class)
    ->prefix('tags')
    ->as('tags.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('/create', 'store')->name('store');
        Route::get('{tag}/edit', 'edit')->name('edit');
        Route::put('{tag}/update', 'update')->name('update');
        Route::delete('{tag}/delete', 'destroy')->name('destroy');
        Route::post('import', 'import')->name('import');
        Route::get('download/template', 'downloadImportTemplate')->name('download.sample_excel');
    });
