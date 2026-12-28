<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CatalogController;
use App\Http\Controllers\Api\DriverController;
use App\Http\Controllers\Api\RideController;
use App\Http\Middleware\ApiTokenAuth;
use Illuminate\Support\Facades\Route;

Route::get('/ping', [CatalogController::class, 'ping']);
Route::get('/settings/public', [CatalogController::class, 'publicSettings']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware(ApiTokenAuth::class)->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/password', [AuthController::class, 'password']);

    Route::post('/estimate', [RideController::class, 'estimate']);

    Route::post('/rides', [RideController::class, 'store']);
    Route::get('/rides/mine', [RideController::class, 'mine']);
    Route::get('/rides/{ride}', [RideController::class, 'show']);
    Route::post('/rides/{ride}/cancel', [RideController::class, 'cancel']);

    Route::post('/rides/{ride}/accept', [DriverController::class, 'accept']);
    Route::post('/rides/{ride}/status', [DriverController::class, 'status']);

    Route::get('/driver/rides', [DriverController::class, 'rides']);
    Route::post('/driver/online', [DriverController::class, 'online']);
    Route::post('/driver/location', [DriverController::class, 'location']);
    Route::post('/driver/settlement', [DriverController::class, 'settlement']);
});
