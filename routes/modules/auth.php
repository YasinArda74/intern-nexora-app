<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::controller(AuthController::class)->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', 'getLogin')->name('login');
        Route::post('/login', 'postLogin');

        Route::get('/register', 'getRegister')->name('register');
        Route::post('/register', 'postRegister');

        Route::get('/forgot-password', 'getForgotPassword')->name('password.request');

        Route::get('/reset-password/{token}', 'getResetPassword')->name('password.reset');

        Route::middleware('throttle:5,1')->group(function () {
            Route::post('/forgot-password', 'postForgotPassword')->name('password.email');
            Route::post('/reset-password', 'postResetPassword')->name('password.update');
        });
    });

    Route::get('logout', 'getLogout')->name('logout')->middleware('auth');
});
