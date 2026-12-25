<?php

use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::post('products/{product}/reviews', [ReviewController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('reviews.store');
