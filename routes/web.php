<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ROOT
Route::get('/', function () {
    return redirect('/login');
});

// ==========================
// LOGIN
// ==========================

Route::get('/login', [LoginController::class, 'index'])
    ->name('login');

Route::post('/login', [LoginController::class, 'authenticate'])
    ->name('login.authenticate');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

// DASHBOARD
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('products', ProductController::class);

    Route::resource('customers', CustomerController::class)
        ->only(['index','show']);

    Route::resource('orders', OrderController::class)
        ->only(['index','show','update']);

    // dst...
});

// ORDER
Route::resource('orders', OrderController::class)
    ->only([
        'index',
        'show',
        'update'
    ]);

// REPORT
Route::get('/reports/sales', [ReportController::class, 'sales'])
    ->name('reports.sales');

Route::get(
             '/reports/sales/export',
              [ReportController::class,'export']
          )->name('reports.sales.export');

// SETTINGS - BANNERS
Route::prefix('settings')->group(function () {

    Route::get('/banners', [BannerController::class, 'index'])
        ->name('settings.banners.index');

    Route::post('/banners', [BannerController::class, 'store'])
        ->name('settings.banners.store');

    Route::delete('/banners/{id}', [BannerController::class, 'destroy'])
        ->name('settings.banners.destroy');

    Route::post('/banners/{id}/toggle', [BannerController::class, 'toggle'])
        ->name('settings.banners.toggle');

Route::get(
    '/settings/general',
    [SettingsController::class, 'index']
    )->name('settings.general');

Route::put(
    '/settings/general',
    [SettingsController::class, 'update']
)->name('settings.general.update');
});

Route::put(
    '/orders/{order}/status',
    [OrderController::class, 'updateStatus']
)->name('orders.status');