<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmergencyReportController;

/*
|--------------------------------------------------------------------------
| Web Routes — SIGAP Bukittinggi Admin Dashboard
|--------------------------------------------------------------------------
*/

// Root redirect ke login
Route::get('/', fn() => redirect()->route('admin.login'));

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // Guest only
    Route::middleware('guest:officer')->group(function () {
        Route::get('login',  [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AdminAuthController::class, 'login'])->name('login.post');
    });

    // Authenticated
    Route::middleware(['admin.auth', 'officer.active'])->group(function () {

        Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

        // Dashboard utama — redirect sesuai instansi
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');


        Route::middleware('instansi:superadmin,rs,puskesmas,damkar,bpbd')
            ->prefix('reports')->name('reports.')->group(function () {
                Route::get('/',                      [EmergencyReportController::class, 'index'])->name('index');
                Route::get('/{id}',                  [EmergencyReportController::class, 'show'])->name('show');
                Route::post('/{id}/status',          [EmergencyReportController::class, 'updateStatus'])->name('status');
                Route::post('/{id}/dispatch',        [EmergencyReportController::class, 'dispatch'])->name('dispatch');
                Route::post('/{id}/selesai',         [EmergencyReportController::class, 'selesai'])->name('selesai');
                Route::post('/{id}/tolak',           [EmergencyReportController::class, 'tolak'])->name('tolak');
            });

        /*
        |--------------------------------------------------------------
        | Super Admin
        |--------------------------------------------------------------
        */
        Route::middleware('instansi:superadmin')->prefix('superadmin')->name('superadmin.')->group(function () {
            Route::get('dashboard', fn() => view('admin.superadmin.dashboard'))->name('dashboard');
        });

        /*
        |--------------------------------------------------------------
        | PMI
        |--------------------------------------------------------------
        */
        Route::middleware('instansi:pmi')->prefix('pmi')->name('pmi.')->group(function () {
            Route::get('dashboard', fn() => view('admin.pmi.dashboard'))->name('dashboard');
        });

        /*
        |--------------------------------------------------------------
        | Rumah Sakit & Puskesmas
        |--------------------------------------------------------------
        */
        Route::middleware('instansi:rs,puskesmas')->prefix('rs')->name('rs.')->group(function () {
            Route::get('dashboard', fn() => view('admin.rs.dashboard'))->name('dashboard');
        });

        /*
        |--------------------------------------------------------------
        | Pemadam Kebakaran
        |--------------------------------------------------------------
        */
        Route::middleware('instansi:damkar')->prefix('damkar')->name('damkar.')->group(function () {
            Route::get('dashboard', fn() => view('admin.damkar.dashboard'))->name('dashboard');
        });

        /*
        |--------------------------------------------------------------
        | BPBD
        |--------------------------------------------------------------
        */
        Route::middleware('instansi:bpbd')->prefix('bpbd')->name('bpbd.')->group(function () {
            Route::get('dashboard', fn() => view('admin.bpbd.dashboard'))->name('dashboard');
        });

    });
});