<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/export', [DashboardController::class, 'export'])->name('dashboard.export');
Route::post('/tickets/{ticket}/status', [DashboardController::class, 'updateStatus'])->name('dashboard.tickets.status');
