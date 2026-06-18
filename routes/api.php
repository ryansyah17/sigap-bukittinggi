<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OfficerAuthController;
use App\Http\Controllers\Api\EmergencyReportController;
use App\Http\Controllers\Api\TrackingController;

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
        Route::get('reports',              [EmergencyReportController::class, 'index']);
        Route::post('reports',             [EmergencyReportController::class, 'store']);
        Route::get('reports/aktif-area',   [EmergencyReportController::class, 'aktifArea']);
        Route::get('reports/{id}',         [EmergencyReportController::class, 'show']);
        Route::post('reports/{id}/rating', [EmergencyReportController::class, 'rating']);

        // Tracking real-time (SSE)
        Route::get('tracking/units',              [TrackingController::class, 'streamUnit']);
        Route::get('tracking/laporan/{reportId}', [TrackingController::class, 'streamLaporan']);
        Route::get('tracking/snapshot',           [TrackingController::class, 'snapshotUnit']);

        // Donor darah
        Route::get('blood/stocks',              [BloodController::class, 'stocks']);
        Route::post('blood/request',            [BloodController::class, 'requestBlood']);
        Route::get('blood/my-requests',         [BloodController::class, 'myRequests']);
        Route::post('blood/register-donor',     [BloodController::class, 'registerDonor']);
        Route::post('blood/toggle-available',   [BloodController::class, 'toggleAvailable']);
    });

});