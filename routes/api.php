<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleScheduleController;
use Illuminate\Support\Facades\Route;

Route::post('/login', LoginController::class)->name('api.login');

Route::get('/health', fn () => [
    'status' => 'ok',
    'service' => config('app.name'),
])->name('api.health');

Route::middleware('auth.token')->group(function (): void {
    Route::apiResource('products', ProductController::class)
        ->parameters(['products' => 'id']);

    Route::apiResource('orders', OrderController::class)
        ->only(['index', 'store', 'show'])
        ->parameters(['orders' => 'id']);

    Route::apiResource('sale-schedules', SaleScheduleController::class)
        ->only(['index', 'store', 'show'])
        ->parameters(['sale-schedules' => 'id']);
});
