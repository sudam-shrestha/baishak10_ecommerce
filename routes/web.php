<?php

use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\OrderController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\PaymentController;
use App\Http\Controllers\Frontend\ShippingAddressController;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Socialite;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get("/", [PageController::class, "home"])->name("home");
Route::get("/dokan-resigtration", [PageController::class, "dokan_registration"])->name("dokan_registration");
Route::post("/dokan-resigtration", [PageController::class, "dokan_registration_submit"])->name("dokan_registration_submit");

Route::get("/products", [PageController::class, "products"])->name("products");
Route::get("/product/{id}", [PageController::class, "product"])->name("product");



// Login User Routes
Route::middleware("auth")->group(function () {

    Route::prefix('shipping-address')->name('shipping-address.')->group(function () {
        Route::get('/', [ShippingAddressController::class, 'index'])->name('index');
        Route::post('/', [ShippingAddressController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [ShippingAddressController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ShippingAddressController::class, 'update'])->name('update');
        Route::delete('/{id}', [ShippingAddressController::class, 'destroy'])->name('destroy');
        Route::put('/{id}/set-default', [ShippingAddressController::class, 'setDefault'])->name('set-default');
    });

    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/store', [CartController::class, 'store'])->name('store');
        Route::put('/{id}', [CartController::class, 'update'])->name('update');
        Route::delete('/{id}', [CartController::class, 'destroy'])->name('destroy');
        Route::delete('/clear/all', [CartController::class, 'clear'])->name('clear');
    });

    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::put('/{id}/cancel', [OrderController::class, 'cancel'])->name('cancel');
        Route::get('/{id}/track', [OrderController::class, 'track'])->name('track');
    });

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/order/confirmation', [CheckoutController::class, 'confirmation'])->name('order.confirmation');

    Route::get("/logout", [AuthController::class, "logout"])->name("logout");

    // Payment
    Route::get("/payment/initiate/{id}", [PaymentController::class, "initiate"])->name("khalti.payment");
});



Route::get('orders/{id}', [OrderController::class, 'show'])->name('orders.show')->middleware('auth:admin');

// Guest User Routes
Route::middleware("unauth")->group(function () {

    Route::get('/auth/redirect', [AuthController::class, "redirect"])->name("redirect");
    Route::get('/auth/callback', [AuthController::class, "callback"]);
    Route::get("/login", [AuthController::class, "login"])->name("login");
});
