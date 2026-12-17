<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'home'])->name('home');

Route::get('/category/{category}', [StorefrontController::class, 'category'])->name('category.show');

Route::get('/urun-detay/{product}', [StorefrontController::class, 'product'])->name('product.show');

Route::get('search', [StorefrontController::class, 'search'])->name('search');

Route::post('/locale', function (Request $request): RedirectResponse {
    $validated = $request->validate([
        'locale' => ['required', 'string', 'in:tr,en'],
    ]);

    $request->session()->put('locale', $validated['locale']);

    return redirect()->back(fallback: route('home'));
})->name('locale.switch');

Route::middleware('auth')->group(function () {
    Route::get('/favorites', function () {
        return view('favorites');
    })->name('favorites');

    Route::middleware('verified')->group(function () {
        Route::get('/sepet', [CartController::class, 'index'])->name('sepet');
        Route::post('/sepet/{product}', [CartController::class, 'store'])->name('cart.store');
        Route::put('/sepet/{cartItem}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/sepet/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');
    });

    Route::get('/profile', [OrderController::class, 'index'])->name('profile');
});
