<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RideController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

// Shop
Route::controller(ShopController::class)->group(function () {
    Route::get('/shop', 'index')->name('shop');
    Route::get('/men', 'men')->name('men');
    Route::get('/women', 'women')->name('women');
    Route::get('/accessories', 'accessories')->name('accessories');
    Route::get('/collections', 'collections')->name('collections');
    Route::get('/collections/{key}', 'collection')->name('collection');
    Route::get('/conditions/{key}', 'condition')->name('condition');
    Route::get('/category/{slug}', 'category')->name('category');
});

Route::controller(ProductController::class)->group(function () {
    Route::get('/products/{product}', 'show')->name('product');
    Route::get('/products/{product}/quick', 'quick')->name('product.quick');
    Route::get('/products/{product}/gallery', 'gallery')->name('product.gallery');
});

Route::get('/search', SearchController::class)->name('search');

// Bag and checkout
Route::controller(CartController::class)->group(function () {
    Route::get('/cart', 'index')->name('cart');
    Route::post('/cart', 'store')->name('cart.add');
    Route::patch('/cart', 'update')->name('cart.update');
    Route::delete('/cart', 'destroy')->name('cart.remove');
});

Route::controller(CheckoutController::class)->group(function () {
    Route::get('/checkout', 'show')->name('checkout');
    Route::post('/checkout', 'store')->name('checkout.store');
    Route::get('/orders/{order}', 'confirmation')->name('order');
});

Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

// Community and content
Route::get('/rides', [RideController::class, 'index'])->name('rides');
Route::post('/rides/{city}', [RideController::class, 'toggle'])->name('rides.toggle');
Route::get('/journal', [JournalController::class, 'index'])->name('journal');
Route::get('/journal/{article}', [JournalController::class, 'show'])->name('journal.show');
Route::get('/info/{page}', InfoController::class)->name('info');
Route::post('/newsletter', NewsletterController::class)->name('newsletter');

// Account
Route::get('/account', [AccountController::class, 'show'])->name('account');
Route::put('/account', [AccountController::class, 'update'])->middleware('auth')->name('account.update');
Route::get('/login', fn () => redirect()->route('account'))->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware(['guest', 'throttle:10,1'])->name('login.store');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest')->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Admin CMS
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [Admin\AuthController::class, 'show'])->name('login');
    Route::post('/login', [Admin\AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.store');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
        Route::resource('products', Admin\ProductController::class)->except('show');
        Route::resource('orders', Admin\OrderController::class)->only(['index', 'show', 'update']);
        Route::resource('customers', Admin\CustomerController::class)->only(['index', 'show']);
        Route::get('/subscribers', [Admin\SubscriberController::class, 'index'])->name('subscribers.index');
        Route::get('/subscribers/export', [Admin\SubscriberController::class, 'export'])->name('subscribers.export');
        Route::delete('/subscribers/{subscriber}', [Admin\SubscriberController::class, 'destroy'])->name('subscribers.destroy');
        Route::resource('articles', Admin\ArticleController::class)->except('show');
        Route::resource('rides', Admin\RideController::class)->except('show');
        Route::resource('pages', Admin\PageController::class)->except('show');
        Route::get('/settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [Admin\SettingController::class, 'update'])->name('settings.update');
    });
});
