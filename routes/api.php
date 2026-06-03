<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OfficerAuthController;

/*
|--------------------------------------------------------------------------
| API Routes — SIGAP Bukittinggi
| Base URL: /api/v1/
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    /*
    |------------------------------------------------------------------
    | AUTH — Masyarakat (Flutter App)
    |------------------------------------------------------------------
    */
    Route::prefix('auth')->group(function () {
        Route::post('register',     [AuthController::class, 'register']);
        Route::post('request-otp',  [AuthController::class, 'requestOtp']);
        Route::post('verify-otp',   [AuthController::class, 'verifyOtp']);
        Route::post('login',        [AuthController::class, 'login']);

        // Route yang butuh token user
        Route::middleware('auth:sanctum')->group(function () {
            Route::get('profile',           [AuthController::class, 'profile']);
            Route::post('update-fcm-token', [AuthController::class, 'updateFcmToken']);
            Route::post('logout',           [AuthController::class, 'logout']);
        });
    });

    /*
    |------------------------------------------------------------------
    | AUTH — Officer / Petugas (Dashboard & App Lapangan)
    |------------------------------------------------------------------
    */
    Route::prefix('officer')->group(function () {
        Route::post('login', [OfficerAuthController::class, 'login']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::get('profile',           [OfficerAuthController::class, 'profile']);
            Route::post('update-lokasi',    [OfficerAuthController::class, 'updateLokasi']);
            Route::post('update-fcm-token', [OfficerAuthController::class, 'updateFcmToken']);
            Route::post('logout',           [OfficerAuthController::class, 'logout']);
        });
    });

    /*
    |------------------------------------------------------------------
    | PLACEHOLDER — akan diisi di fase berikutnya
    |------------------------------------------------------------------
    */
    Route::middleware('auth:sanctum')->group(function () {

        // Laporan darurat
        // Route::apiResource('reports', EmergencyReportController::class);

        // Donor darah
        // Route::apiResource('blood-requests', BloodRequestController::class);
        // Route::get('blood-stocks', [BloodStockController::class, 'index']);

        // Ambulans & unit
        // Route::get('ambulances', [AmbulanceController::class, 'index']);
        // Route::get('fire-units', [FireUnitController::class, 'index']);

        // Bencana & bantuan
        // Route::apiResource('disasters', DisasterController::class);
        // Route::apiResource('aid-items', AidItemController::class);

    });

});