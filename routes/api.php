<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::post('/login', LoginController::class)->name('api.login');

Route::get('/health', fn () => [
    'status' => 'ok',
    'service' => config('app.name'),
])->name('api.health');
