<?php

use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\PageController;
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

    Route::get("/logout", [AuthController::class, "logout"])->name("logout");
});



// Guest User Routes
Route::middleware("unauth")->group(function () {

    Route::get('/auth/redirect', [AuthController::class, "redirect"])->name("redirect");
    Route::get('/auth/callback', [AuthController::class, "callback"]);
    Route::get("/login", [AuthController::class, "login"])->name("login");
});
