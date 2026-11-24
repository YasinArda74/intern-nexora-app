<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('test', function () {
    $category = Category::query()->with(['children', 'parents'])->find(3);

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

    Route::get('/sepet', function () {
        return view('cart');
    })->name('sepet');

    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');
});

// Profile Routes
Route::middleware('auth')->prefix('profile')->as('profile.')->group(function () {
    Route::middleware('role:admin')->group(function () {
        Route::view('management', 'modules.management.index')->name('management.index');

        Route::controller(TagController::class)
            ->prefix('tags')
            ->as('tags.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('{tag}/edit', 'edit')->name('edit');
                Route::put('{tag}', 'update')->name('update');
                Route::delete('{tag}', 'destroy')->name('destroy');
                Route::post('import', 'import')->name('import');
                Route::get('download/template', 'downloadImportTemplate')->name('download.sample_excel');
            });
    });

    // region Categories Routes
    Route::middleware('role:admin')
        ->controller(CategoryController::class)
        ->prefix('categories')
        ->as('categories.')
        ->group(function () {
            Route::get('/', 'getIndex')->name('index');

            Route::get('create', 'getCreate')->name('create');
            Route::post('create', 'postCreate');

            Route::post('import', 'importCategories')->name('import');
            Route::get('download/template', 'downloadCategoryImportTemplate')->name('download.sample_excel');

            Route::get('{category}/edit', 'getDetail')->name('detail');
            Route::put('{category}/update', 'putUpdate')->name('update');

            Route::delete('{category}/delete', 'getDelete')->name('delete');
        });
    // endregion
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
