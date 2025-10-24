<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

// Welcome page (optional)
Route::get('/welcome', function () {
    return view('welcome');
});

// Dashboard Routes - Optimized for patient comparison
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/laporan-bulanan', [DashboardController::class, 'laporanBulanan'])->name('laporan.bulanan');

// Essential API Routes only
Route::prefix('api/dashboard')->group(function () {
    Route::post('/refresh', [DashboardController::class, 'refreshData']);
    Route::get('/export-csv', [DashboardController::class, 'getExportCSVData']);
    Route::get('/laporan-bulanan', [DashboardController::class, 'getLaporanBulanan']);
    Route::get('/export-pasien-bulanan', [DashboardController::class, 'exportPasienBulanan']);
});
