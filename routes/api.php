<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;



Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);


Route::middleware(['auth:sanctum', \App\Http\Middleware\ResolveTenant::class])->group(function () {
    Route::apiResource('products', ProductController::class);
    Route::post('orders', [OrderController::class, 'store']);
    Route::post('orders/{id}/cancel', [OrderController::class, 'cancel']);
    Route::post('orders/{id}/mark-as-paid', [OrderController::class, 'markAsPaid']);
    Route::get('reports/daily-sales', [ReportController::class, 'dailySales']);
    Route::get('reports/top-products', [ReportController::class, 'topProducts']);
    Route::get('reports/low-stock', [ReportController::class, 'lowStock']);
    Route::post('logout', [AuthController::class, 'logout']);
});