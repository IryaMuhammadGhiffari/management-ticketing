<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth'])->group(function () {
    Route::get('/password', [AuthController::class, 'showChangePassword'])->name('password.edit');
    Route::post('/password', [AuthController::class, 'changePassword'])->name('password.update');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/export', [DashboardController::class, 'export'])->name('dashboard.export');
    Route::post('/tickets/{ticket}/status', [DashboardController::class, 'updateStatus'])->name('dashboard.tickets.status');
    Route::get('/tickets/{ticket}/egzy-comments', [DashboardController::class, 'egzyComments'])->name('dashboard.tickets.egzy-comments');
    Route::post('/tickets/{ticket}/egzy-comments', [DashboardController::class, 'postEgzyComment'])->name('dashboard.tickets.egzy-comments.post');
});