<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('test', function () {
    $category = \App\Models\Category::query()->with(['children', 'parents'])->find(3);

    dd($category->toArray());
});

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
Route::middleware('role:admin')->group(function () {
    Route::get('/profile/categories', [CategoryController::class, 'index'])->name('profileCategories');
    Route::post('/profile/categories', [CategoryController::class, 'addCategory']);
    Route::post('/profile/categories/import', [CategoryController::class, 'importCategories'])->name('importCategories');
    Route::get('/profile/categories/import/template', [CategoryController::class, 'downloadCategoryImportTemplate'])->name('categoryImportTemplate');
    Route::get('/profile/categories/{category}/edit', [CategoryController::class, 'editCategory'])->name('editCategories');
    Route::put('/profile/categories/{category}', [CategoryController::class, 'updateCategory'])->name('updateCategories');
    Route::delete('/profile/categories/{category}', [CategoryController::class, 'deleteCategory'])->name('deleteCategories');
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
