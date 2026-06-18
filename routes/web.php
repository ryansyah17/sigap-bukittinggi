<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmergencyReportController;
use App\Http\Controllers\Admin\SuperAdmin\DashboardController as SuperDashboard;
use App\Http\Controllers\Admin\SuperAdmin\OfficerController;
use App\Http\Controllers\Admin\SuperAdmin\UserController;
use App\Http\Controllers\Admin\SuperAdmin\ActivityLogController;
use App\Http\Controllers\Admin\SuperAdmin\BroadcastController;
use App\Http\Controllers\Admin\Pmi\DashboardController as PmiDashboard;
use App\Http\Controllers\Admin\Pmi\BloodStockController;
use App\Http\Controllers\Admin\Pmi\BloodRequestController;
use App\Http\Controllers\Admin\Pmi\BloodDonorController;

Route::get('/', fn() => redirect()->route('admin.login'));

Route::prefix('admin')->name('admin.')->group(function () {

    Route::middleware('guest:officer')->group(function () {
        Route::get('login',  [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AdminAuthController::class, 'login'])->name('login.post');
    });

    Route::middleware(['admin.auth', 'officer.active'])->group(function () {

        Route::post('logout',   [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Laporan darurat
        Route::middleware('instansi:superadmin,rs,puskesmas,damkar,bpbd')
            ->prefix('reports')->name('reports.')->group(function () {
                Route::get('/',               [EmergencyReportController::class, 'index'])->name('index');
                Route::get('/{id}',           [EmergencyReportController::class, 'show'])->name('show');
                Route::post('/{id}/status',   [EmergencyReportController::class, 'updateStatus'])->name('status');
                Route::post('/{id}/dispatch', [EmergencyReportController::class, 'dispatch'])->name('dispatch');
                Route::post('/{id}/selesai',  [EmergencyReportController::class, 'selesai'])->name('selesai');
                Route::post('/{id}/tolak',    [EmergencyReportController::class, 'tolak'])->name('tolak');
            });

        // Super Admin
        Route::middleware('instansi:superadmin')
            ->prefix('superadmin')->name('superadmin.')->group(function () {
                Route::get('dashboard', [SuperDashboard::class, 'index'])->name('dashboard');

                Route::prefix('officers')->name('officers.')->group(function () {
                    Route::get('/',             [OfficerController::class, 'index'])->name('index');
                    Route::get('/create',       [OfficerController::class, 'create'])->name('create');
                    Route::post('/',            [OfficerController::class, 'store'])->name('store');
                    Route::get('/{id}/edit',    [OfficerController::class, 'edit'])->name('edit');
                    Route::put('/{id}',         [OfficerController::class, 'update'])->name('update');
                    Route::post('/{id}/toggle', [OfficerController::class, 'toggleActive'])->name('toggle');
                    Route::delete('/{id}',      [OfficerController::class, 'destroy'])->name('destroy');
                });

                Route::prefix('users')->name('users.')->group(function () {
                    Route::get('/',              [UserController::class, 'index'])->name('index');
                    Route::get('/{id}',          [UserController::class, 'show'])->name('show');
                    Route::post('/{id}/toggle',  [UserController::class, 'toggleActive'])->name('toggle');
                    Route::post('/{id}/restore', [UserController::class, 'restore'])->name('restore');
                    Route::delete('/{id}',       [UserController::class, 'destroy'])->name('destroy');
                });

                Route::prefix('broadcast')->name('broadcast.')->group(function () {
                    Route::get('/',  [BroadcastController::class, 'index'])->name('index');
                    Route::post('/', [BroadcastController::class, 'store'])->name('store');
                });

                Route::get('activity-logs', [ActivityLogController::class, 'index'])
                    ->name('activity-logs.index');
            });

        // PMI
        Route::middleware('instansi:pmi,superadmin')
            ->prefix('pmi')->name('pmi.')->group(function () {
                Route::get('dashboard', [PmiDashboard::class, 'index'])->name('dashboard');

                // Stok darah
                Route::prefix('blood-stock')->name('blood-stock.')->group(function () {
                    Route::get('/',                [BloodStockController::class, 'index'])->name('index');
                    Route::put('/{id}',            [BloodStockController::class, 'update'])->name('update');
                    Route::post('/{id}/tambah',    [BloodStockController::class, 'tambah'])->name('tambah');
                    Route::post('/{id}/kurangi',   [BloodStockController::class, 'kurangi'])->name('kurangi');
                });

                // Permintaan donor
                Route::prefix('blood-requests')->name('blood-requests.')->group(function () {
                    Route::get('/',              [BloodRequestController::class, 'index'])->name('index');
                    Route::get('/{id}',          [BloodRequestController::class, 'show'])->name('show');
                    Route::post('/{id}/proses',  [BloodRequestController::class, 'proses'])->name('proses');
                    Route::post('/{id}/penuhi',  [BloodRequestController::class, 'penuhi'])->name('penuhi');
                    Route::post('/{id}/tolak',   [BloodRequestController::class, 'tolak'])->name('tolak');
                });

                // Data donor
                Route::prefix('blood-donors')->name('blood-donors.')->group(function () {
                    Route::get('/',         [BloodDonorController::class, 'index'])->name('index');
                    Route::get('/cocok',    [BloodDonorController::class, 'cariCocok'])->name('cocok');
                    Route::post('/hubungi', [BloodDonorController::class, 'hubungiDonor'])->name('hubungi');
                });
            });

        // RS & Puskesmas
        Route::middleware('instansi:rs,puskesmas,superadmin')
            ->prefix('rs')->name('rs.')->group(function () {
                Route::get('dashboard', fn() => view('admin.rs.dashboard'))->name('dashboard');
            });

        // Damkar
        Route::middleware('instansi:damkar,superadmin')
            ->prefix('damkar')->name('damkar.')->group(function () {
                Route::get('dashboard', fn() => view('admin.damkar.dashboard'))->name('dashboard');
            });

        // BPBD
        Route::middleware('instansi:bpbd,superadmin')
            ->prefix('bpbd')->name('bpbd.')->group(function () {
                Route::get('dashboard', fn() => view('admin.bpbd.dashboard'))->name('dashboard');
            });
    });
});