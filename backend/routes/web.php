<?php

use App\Http\Controllers\Backend\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth:sanctum')->prefix('backend')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('backend.dashboard');
    Route::get('/statistics/export', [StatisticController::class, 'export'])->name('backend.statistics.export');
    Route::delete('/statistics/reset', [StatisticController::class, 'reset'])->name('backend.statistics.reset');
});
