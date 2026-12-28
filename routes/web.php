<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RideController;
use App\Http\Controllers\Admin\RiderController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SettlementController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin');

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/drivers', [DriverController::class, 'index'])->name('admin.drivers');
    Route::post('/drivers/{user}/{action}', [DriverController::class, 'update'])
        ->whereIn('action', ['approve', 'suspend', 'activate'])->name('admin.drivers.update');

    Route::get('/riders', [RiderController::class, 'index'])->name('admin.riders');

    Route::get('/rides', [RideController::class, 'index'])->name('admin.rides');

    Route::get('/settlements', [SettlementController::class, 'index'])->name('admin.settlements');
    Route::post('/settlements/{settlement}/{action}', [SettlementController::class, 'update'])
        ->whereIn('action', ['confirm', 'reject'])->name('admin.settlements.update');

    Route::get('/settings', [SettingController::class, 'edit'])->name('admin.settings');
    Route::post('/settings', [SettingController::class, 'update'])->name('admin.settings.update');

    Route::get('/reports', [ReportController::class, 'index'])->name('admin.reports');
});
