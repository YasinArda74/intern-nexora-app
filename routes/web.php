<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/catgory', function () {
    return view('category');
})->name('category');

Route::get('/favorites', function () {
    return view('favorites');
})->name('favorites');

Route::get('/sepet', function () {
    return view('cart');
})->name('sepet');

Route::get('/urun-detay', function () {
    return view('product');
})->name('detay');

Route::get('/profile', function () {
    return view('profile');
})->name('profile');
