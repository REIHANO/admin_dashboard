<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

Route::get('/', [OrderController::class, 'dashboard']);
Route::prefix('admin')->group(function () {
Route::get('/dashboard', [OrderController::class, 'dashboard'])->name('admin.dashboard');
Route::resource('orders', OrderController::class);
});