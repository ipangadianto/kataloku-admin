<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BannerApiController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\SettingsApiController;

/*
|--------------------------------------------------------------------------
| PUBLIC API
|--------------------------------------------------------------------------
*/

// AUTH
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// PRODUCT
Route::get('/products', [ProductApiController::class, 'index']);
Route::get('/products/{id}', [ProductApiController::class, 'show']);

// BANNER
Route::get('/banners', [BannerApiController::class, 'index']);

// SETTINGS
Route::get('/settings', [SettingsApiController::class, 'index']);


/*
|--------------------------------------------------------------------------
| PROTECTED API
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    // CUSTOMER
    Route::get('/me', [AuthController::class, 'me']);

    Route::put('/profile', [AuthController::class, 'updateProfile']);

    Route::post('/logout', [AuthController::class, 'logout']);

    // ORDER
    Route::post('/orders', [OrderController::class, 'store']);

    Route::get('/orders', [OrderController::class, 'index']);

    Route::get('/orders/{invoice}', [OrderController::class, 'show']);

    Route::put('/orders/{order}/status', [OrderController::class, 'updateStatus']);

});