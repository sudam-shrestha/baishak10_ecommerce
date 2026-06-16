<?php

use App\Http\Controllers\Frontend\PageController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get("/", [PageController::class,"home"])->name("home");
Route::get("/dokan-resigtration", [PageController::class,"dokan_registration"])->name("dokan_registration");
Route::post("/dokan-resigtration", [PageController::class,"dokan_registration_submit"])->name("dokan_registration_submit");

Route::get("/products", [PageController::class,"products"])->name("products");
Route::get("/product/{id}", [PageController::class,"product"])->name("product");
