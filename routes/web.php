<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

// Welcome page (optional)
Route::get('/welcome', function () {
    return view('welcome');
});

// Dashboard Routes
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// API Routes untuk Dashboard
Route::prefix('api/dashboard')->group(function () {
    Route::get('/statistics', [DashboardController::class, 'getStatistics']);
    Route::get('/poli-comparison', [DashboardController::class, 'getPoliComparison']);
    Route::get('/trend', [DashboardController::class, 'getTrend']);
    Route::get('/detail-table', [DashboardController::class, 'getDetailTable']);
    Route::get('/additional-statistics', [DashboardController::class, 'getAdditionalStatistics']);
    Route::get('/data', [DashboardController::class, 'getDashboardData']);
});
