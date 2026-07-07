<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

Route::post('/login', LoginController::class)->name('api.login');

Route::get('/health', fn () => [
    'status' => 'ok',
    'service' => config('app.name'),
])->name('api.health');

Route::middleware('auth.token')->group(function (): void {
    Route::get('/stores', [StoreController::class, 'index'])->name('api.stores.index');
    Route::get('/stores/{id}', [StoreController::class, 'show'])
        ->whereNumber('id')
        ->name('api.stores.show');
});
