<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/catgory', function () {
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



Route::get('/login', [AuthController::class, 'getLogin'])->name('login');
Route::post('/login', [AuthController::class, 'postLogin']);


Route::get('/register', [AuthController::class, 'getRegister'])->name('register');
Route::post('/register', [AuthController::class, 'postRegister']);

Route::get('/logout', [AuthController::class, 'getLogout'])->name('logout');
