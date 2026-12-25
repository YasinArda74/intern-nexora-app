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

    Route::post('logout', 'postLogout')->name('logout')->middleware('auth');

    Route::middleware('auth')->group(function () {
        Route::get('/email/verify', 'getVerifyEmail')->name('verification.notice');

        Route::middleware('throttle:6,1')->group(function () {
            Route::get('/email/verify/{id}/{hash}', 'getVerifyEmailConfirm')->middleware('signed')->name('verification.verify');
            Route::post('/email/verification-notification', 'postVerificationNotification')->name('verification.send');
        });
    });
});
