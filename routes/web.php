<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

// Welcome page (optional)
Route::get('/welcome', function () {
    return view('welcome');
});

// Dashboard Routes
// TEMPORARY: Using legacy until Node.js is installed and npm build is run
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/vue', [DashboardController::class, 'vueIndex'])->name('dashboard.vue');
Route::get('/legacy', [DashboardController::class, 'index'])->name('dashboard.legacy');
Route::get('/laporan-bulanan', [DashboardController::class, 'laporanBulanan'])->name('laporan.bulanan');

// TODO: After installing Node.js and running 'npm run build', change to:
// Route::get('/', [DashboardController::class, 'vueIndex'])->name('dashboard');

// API Routes untuk Dashboard
Route::prefix('api/dashboard')->group(function () {
    Route::get('/statistics', [DashboardController::class, 'getStatistics']);
    Route::get('/poli-comparison', [DashboardController::class, 'getPoliComparison']);
    Route::get('/trend', [DashboardController::class, 'getTrend']);
    Route::get('/detail-table', [DashboardController::class, 'getDetailTable']);
    Route::get('/additional-statistics', [DashboardController::class, 'getAdditionalStatistics']);
    Route::get('/data', [DashboardController::class, 'getDashboardData']);
    Route::post('/refresh', [DashboardController::class, 'refreshData']);
    Route::get('/export-csv', [DashboardController::class, 'getExportCSVData']);
    Route::get('/laporan-bulanan', [DashboardController::class, 'getLaporanBulanan']);
    Route::get('/export-pasien-bulanan', [DashboardController::class, 'exportPasienBulanan']);
});
