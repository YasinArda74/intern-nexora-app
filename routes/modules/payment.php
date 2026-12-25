<?php

use App\Http\Controllers\PaymentController;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

Route::post('orders/{order}/pay', [PaymentController::class, 'pay'])
    ->middleware(['auth', 'verified'])
    ->name('payments.pay');

// iyzico başka bir alan adından POST eder: tarayıcı oturum çerezini göndermez, yeni oturum açılırsa kullanıcının çerezi ezilir
Route::post('payments/iyzico/callback', [PaymentController::class, 'callback'])
    ->withoutMiddleware([StartSession::class, ShareErrorsFromSession::class, PreventRequestForgery::class, SetLocale::class])
    ->name('payments.callback');
