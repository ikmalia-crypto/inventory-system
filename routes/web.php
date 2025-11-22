<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/dashboard');
});

use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index']);

// Auth routes
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\ReportController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// Inventory routes - protect with role middleware
Route::get('/inventory/products', [ProductController::class, 'index'])
    ->middleware(\App\Http\Middleware\RoleMiddleware::class.':admin|gudang');

// PENTING: Route yang lebih spesifik (create, edit) harus di ATAS route dengan parameter {product}
Route::get('/inventory/products/create', [ProductController::class, 'create'])
    ->middleware(\App\Http\Middleware\RoleMiddleware::class.':admin');

Route::post('/inventory/products', [ProductController::class, 'store'])
    ->middleware(\App\Http\Middleware\RoleMiddleware::class.':admin');

Route::get('/inventory/products/{product}/edit', [ProductController::class, 'edit'])
    ->middleware(\App\Http\Middleware\RoleMiddleware::class.':admin');

Route::post('/inventory/products/{product}', [ProductController::class, 'update'])
    ->middleware(\App\Http\Middleware\RoleMiddleware::class.':admin');

Route::post('/inventory/products/{product}/delete', [ProductController::class, 'destroy'])
    ->middleware(\App\Http\Middleware\RoleMiddleware::class.':admin');

// Route dengan parameter {product} di paling bawah
Route::get('/inventory/products/{product}', [ProductController::class, 'show'])
    ->middleware(\App\Http\Middleware\RoleMiddleware::class.':admin|gudang');

Route::get('/inventory/stock/in', [StockController::class, 'inForm'])
    ->middleware(\App\Http\Middleware\RoleMiddleware::class.':gudang');
Route::post('/inventory/stock/in', [StockController::class, 'storeIn'])
    ->middleware(\App\Http\Middleware\RoleMiddleware::class.':gudang');
Route::get('/inventory/stock/out', [StockController::class, 'outForm'])
    ->middleware(\App\Http\Middleware\RoleMiddleware::class.':gudang|admin');

Route::get('/inventory/stock', [StockController::class, 'index'])
    ->middleware(\App\Http\Middleware\RoleMiddleware::class.':gudang|admin');
Route::post('/inventory/stock/out', [StockController::class, 'storeOut'])
    ->middleware(\App\Http\Middleware\RoleMiddleware::class.':gudang|admin');

Route::get('/inventory/reports', [ReportController::class, 'index'])
    ->middleware(\App\Http\Middleware\RoleMiddleware::class.':admin|gudang');