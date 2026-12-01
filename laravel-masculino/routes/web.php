<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/data', [DashboardController::class, 'data'])->name('dashboard.data');

// Legacy order dashboard (kept for backward-compat with named route references)
Route::get('/orders/dashboard', [OrderController::class, 'index'])->name('orders.dashboard');

Route::get('/greet/{name}', function ($name) {
    return response()->json([
        'name' => $name,
        'message' => "Hello, welcome to Laravel, $name"
    ]);
});