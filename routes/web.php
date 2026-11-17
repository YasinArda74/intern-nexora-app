<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/category', function () {
    return view('category');
})->name('category');


Route::get('/urun-detay', function () {
    return view('product');
})->name('detay');

Route::middleware('auth')->group(function () {

    Route::get('/favorites', function () {
        return view('favorites');
    })->name('favorites');

    Route::get('/sepet', function () {
        return view('cart');
    })->name('sepet');

    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');
});

// Auth Routes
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
