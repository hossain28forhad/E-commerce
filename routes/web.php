<?php

use App\Http\Controllers\Admin\CategoryController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Customer\AccountController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductVariationController;

/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');


/*
|--------------------------------------------------------------------------
| Admin Authentication
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AdminLoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [AdminLoginController::class, 'store'])
        ->name('login.store');

    Route::middleware(['auth', 'admin'])->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::post('/logout', [AdminLoginController::class, 'destroy'])
            ->name('logout');

        // Category Management
        Route::get('/categories/data', [CategoryController::class, 'data'])
            ->name('categories.data');

        Route::resource('categories', CategoryController::class)
            ->except(['show', 'create', 'edit']);

        // Product Management
        Route::get('/products/data', [ProductController::class, 'data'])
            ->name('products.data');

        Route::resource('products', ProductController::class)
            ->except(['show', 'create', 'edit']);

        // Product Variations
        Route::get('/product-variations/data', [ProductVariationController::class, 'data'])
            ->name('product-variations.data');

        Route::resource('product-variations', ProductVariationController::class)
            ->except(['show', 'create', 'edit']);
    });
});


/*
|--------------------------------------------------------------------------
| Customer Authentication
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [CustomerAuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [CustomerAuthController::class, 'login'])
        ->name('login.store');

    Route::get('/register', [CustomerAuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [CustomerAuthController::class, 'register'])
        ->name('register.store');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login')
        ->with('success', 'You have been logged out successfully.');
})->middleware('auth')->name('logout');


/*
|--------------------------------------------------------------------------
| Customer Account
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'customer'])->group(function () {

    Route::get('/my-account', [AccountController::class, 'index'])
        ->name('customer.account');

    Route::post('/logout', [CustomerAuthController::class, 'logout'])
        ->name('logout');
});
