<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CourierManagement\PackageController;
use App\Http\Controllers\CourierManagement\TrackingController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Authentication
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Public route - Track package
Route::get('/track/{tracking_number}', [TrackingController::class, 'track']);

Route::get('/me', function () {
    return auth()->user();
});

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {

    // Admin routes
    Route::middleware('admin')->group(function () {
        Route::apiResource('packages', PackageController::class);
        Route::post('/packages/{id}/assign', [PackageController::class, 'assignCourier']);
        Route::get('/reports/status', [PackageController::class, 'reportByStatus']);
        Route::get('/reports/courier/{id}', [PackageController::class, 'reportByCourier']);
         Route::get('/admin/couriers', [PackageController::class, 'listCouriers']);
         Route::post('/admin/packages/{id}/status', [PackageController::class, 'updateStatusAdmin']);
    });

    // Courier routes
    Route::middleware('courier')->group(function () {
        Route::get('/my-packages', [PackageController::class, 'courierPackages']);
        Route::post('/packages/{id}/status', [PackageController::class, 'updateStatus']);
    });
    Route::post('/logout', [AuthController::class, 'logout']);
});