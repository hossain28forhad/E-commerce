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

use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Admin\OrderController;

use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\CouponApplyController;

use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Customer\ProductReviewController;
use App\Http\Controllers\Admin\ProductReviewController as AdminProductReviewController;

use App\Http\Controllers\Customer\WishlistController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\Customer\ProductQuestionController;
use App\Http\Controllers\Admin\ProductQuestionController as AdminProductQuestionController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\FaqController as PublicFaqController;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\Admin\StockMovementController;

use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\PurchaseController;

/*
|--------------------------------------------------------------------------
| Customer Storefront
|--------------------------------------------------------------------------
*/

Route::get('/', [StorefrontController::class, 'home'])
    ->name('home');
Route::get('/shop', [StorefrontController::class, 'shop'])
    ->name('shop');
Route::get('/faqs', [PublicFaqController::class, 'index'])
    ->name('faqs.index');
Route::get('/products/{slug}', [StorefrontController::class, 'show'])
    ->name('products.show');

// Coupon Apply / Remove
Route::post('/coupon/apply', [CouponApplyController::class, 'apply'])
    ->name('coupon.apply');
Route::delete('/coupon/remove', [CouponApplyController::class, 'remove'])
    ->name('coupon.remove');

// Product Comparison
Route::get('/compare', [CompareController::class, 'index'])
    ->name('compare.index');
Route::post('/compare/{product}', [CompareController::class, 'store'])
    ->name('compare.store');
Route::delete('/compare/{product}', [CompareController::class, 'destroy'])
    ->name('compare.destroy');
Route::delete('/compare', [CompareController::class, 'clear'])
    ->name('compare.clear');

/*
|--------------------------------------------------------------------------
| Shopping Cart
|--------------------------------------------------------------------------
*/

Route::get('/cart', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/cart/add', [CartController::class, 'add'])
    ->name('cart.add');
Route::patch('/cart/update/{key}', [CartController::class, 'update'])
    ->name('cart.update');
Route::delete('/cart/remove/{key}', [CartController::class, 'remove'])
    ->name('cart.remove');
Route::delete('/cart/clear', [CartController::class, 'clear'])
    ->name('cart.clear');


/*
|--------------------------------------------------------------------------
| Checkout
|--------------------------------------------------------------------------
*/

Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('checkout.index');
Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])
    ->name('checkout.place');
Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])
    ->name('checkout.success');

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
        Route::post('/products/bulk-action', [ProductController::class, 'bulkAction'])
            ->name('products.bulk-action');
        Route::post('/products/export', [ProductController::class, 'export'])
            ->name('products.export');
        Route::post('/products/import', [ProductController::class, 'import'])
            ->name('products.import');
        Route::resource('products', ProductController::class)
            ->except(['show', 'create', 'edit']);

        // Product Variations
        Route::get('/product-variations/data', [ProductVariationController::class, 'data'])
            ->name('product-variations.data');

        Route::resource('product-variations', ProductVariationController::class)
            ->except(['show', 'create', 'edit']);

        // Order Management
        Route::get('/orders/data', [OrderController::class, 'data'])
            ->name('orders.data');
        Route::get('/orders/{order}', [OrderController::class, 'show'])
            ->name('orders.show');
        Route::put('/orders/{order}/status', [OrderController::class, 'updateStatus'])
            ->name('orders.update-status');
        Route::get('/orders', [OrderController::class, 'index'])
            ->name('orders.index');
        Route::get('/customers/data', [CustomerController::class, 'data'])
            ->name('customers.data');
        Route::get('/customers/{customer}', [CustomerController::class, 'show'])
            ->name('customers.show');
        Route::patch('/customers/{customer}/status', [CustomerController::class, 'updateStatus'])
            ->name('customers.update-status');
        Route::get('/customers', [CustomerController::class, 'index'])
            ->name('customers.index');

        // Coupon Management
        Route::get('/coupons/data', [CouponController::class, 'data'])
            ->name('coupons.data');
        Route::get('/coupons/{coupon}', [CouponController::class, 'show'])
            ->name('coupons.show');
        Route::post('/coupons', [CouponController::class, 'store'])
            ->name('coupons.store');
        Route::put('/coupons/{coupon}', [CouponController::class, 'update'])
            ->name('coupons.update');
        Route::delete('/coupons/{coupon}', [CouponController::class, 'destroy'])
            ->name('coupons.destroy');
        Route::get('/coupons', [CouponController::class, 'index'])
            ->name('coupons.index');

        // Brand Management
        Route::prefix('brands')->name('brands.')->controller(BrandController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/data', 'data')->name('data');
            Route::post('/', 'store')->name('store');
            Route::get('/{brand}', 'show')->name('show');
            Route::put('/{brand}', 'update')->name('update');
            Route::delete('/{brand}', 'destroy')->name('destroy');
        });

        // Product Review Management
        Route::prefix('reviews')->name('reviews.')->controller(AdminProductReviewController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::patch('/{review}/approve', 'approve')->name('approve');
            Route::patch('/{review}/reject', 'reject')->name('reject');
            Route::delete('/{review}', 'destroy')->name('destroy');
        });

        // Admin Product Questions & Answers.
        Route::prefix('questions')->name('questions.')->group(function () {
            Route::get('/', [AdminProductQuestionController::class, 'index'])
                ->name('index');
            Route::put('/{question}/answer', [AdminProductQuestionController::class, 'answer'])
                ->name('answer');
            Route::patch('/{question}/approve', [AdminProductQuestionController::class, 'approve'])
                ->name('approve');
            Route::patch('/{question}/reject', [AdminProductQuestionController::class, 'reject'])
                ->name('reject');
            Route::delete('/{question}', [AdminProductQuestionController::class, 'destroy'])
                ->name('destroy');
        });

        // FAQ Management
        Route::prefix('faqs')->name('faqs.')->group(function () {
            Route::get('/', [FaqController::class, 'index'])->name('index');
            Route::post('/', [FaqController::class, 'store'])->name('store');
            Route::put('/{faq}', [FaqController::class, 'update'])->name('update');
            Route::patch('/{faq}/toggle-status', [FaqController::class, 'toggleStatus'])
                ->name('toggle-status');
            Route::delete('/{faq}', [FaqController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('products/{product}/images')
            ->name('products.images.')
            ->controller(ProductImageController::class)
            ->group(function () {
                Route::post('/', 'store')->name('store');
                Route::delete('/{image}', 'destroy')->name('destroy');
                Route::put('/reorder', 'reorder')->name('reorder');
            });
        // Inventory Management
        Route::prefix('inventory')
            ->name('inventory.')
            ->controller(StockMovementController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/export', 'export')->name('export');
                Route::post('/adjust', 'adjust')->name('adjust');
                Route::get('/history', 'history')->name('history');
            });

        // Supplier Management
        Route::resource('suppliers', SupplierController::class)
            ->only(['index', 'store', 'update', 'destroy']);
        // Purchase Management
        Route::resource('purchases', PurchaseController::class)
            ->only(['index', 'create', 'store', 'show']);

        Route::patch('/purchases/{purchase}/receive', [PurchaseController::class, 'receive'])
            ->name('purchases.receive');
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

    // Customer Dashboard
    Route::get('/my-account', [AccountController::class, 'index'])
        ->name('customer.account');

    // Customer Orders
    Route::get('/my-account/orders', [CustomerOrderController::class, 'index'])
        ->name('customer.orders.index');
    Route::get('/my-account/orders/{order}', [CustomerOrderController::class, 'show'])
        ->name('customer.orders.show');

    // Product Reviews
    Route::post('/products/{product}/reviews', [ProductReviewController::class, 'store'])
        ->name('customer.reviews.store');
    Route::put('/my-account/reviews/{review}', [ProductReviewController::class, 'update'])
        ->name('customer.reviews.update');
    Route::delete('/my-account/reviews/{review}', [ProductReviewController::class, 'destroy'])
        ->name('customer.reviews.destroy');

    // Customer Wishlist Routes
    Route::prefix('my-account/wishlist')
        ->name('customer.wishlist.')
        ->controller(WishlistController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/{product}', 'store')->name('store');
            Route::delete('/{wishlist}', 'destroy')->name('destroy');
            Route::post('/{wishlist}/add-to-cart', 'addToCart')->name('add-to-cart');
        });

    // Customer Product Questions.
    Route::get('/my-account/questions', [ProductQuestionController::class, 'index'])
        ->name('customer.questions.index');
    Route::post('/products/{product}/questions', [ProductQuestionController::class, 'store'])
        ->name('customer.questions.store');
    Route::delete('/my-account/questions/{question}', [ProductQuestionController::class, 'destroy'])
        ->name('customer.questions.destroy');
    // Customer Logout
    Route::post('/logout', [CustomerAuthController::class, 'logout'])
        ->name('logout');
});
