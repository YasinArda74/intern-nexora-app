<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::controller(ProfileController::class)
    ->middleware(['auth', 'verified'])
    ->prefix('profile')
    ->as('profile.')
    ->group(function () {
        Route::get('/personal-information', 'edit')->name('edit');
        Route::put('/personal-information', 'update')->name('update');
    });
