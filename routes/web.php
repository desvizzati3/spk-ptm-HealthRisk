<?php

use App\Http\Controllers\KuesionerController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BobotController;
use App\Http\Controllers\Admin\HasilController;
use App\Http\Controllers\Admin\SuperAdminController;
use App\Http\Controllers\Admin\ActivityLogController;
use Illuminate\Support\Facades\Route;

// ── Halaman publik (tanpa login) ────────────────────────────────
Route::get('/', fn() => view('landing'))->name('home');

Route::get('/kuesioner',  [KuesionerController::class, 'create'])->name('kuesioner');
Route::post('/kuesioner', [KuesionerController::class, 'store'])->name('kuesioner.store');
Route::get('/hasil/{id}', [KuesionerController::class, 'show'])->name('hasil.show');

// ── Admin ────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {

    // Login (hanya untuk tamu, redirect ke dashboard jika sudah login)
    Route::middleware('guest')->group(function () {
        Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login']);
    });

    // Semua route admin lain diproteksi middleware 'admin'
    Route::middleware('admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/',       [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/profile/password',  [AuthController::class, 'editPassword'])->name('profile.password');
        Route::put('/profile/password',  [AuthController::class, 'updatePassword'])->name('profile.update-password');

        Route::get('/bobot',                  [BobotController::class, 'index'])->name('bobot.index');
        Route::put('/bobot/{penyakit}',       [BobotController::class, 'update'])->name('bobot.update');

        Route::get('/hasil',                      [HasilController::class, 'index'])->name('hasil.index');
        Route::get('/hasil/export/csv',           [HasilController::class, 'exportCsv'])->name('hasil.export-csv');
        Route::get('/hasil/export/pdf',           [HasilController::class, 'exportPdf'])->name('hasil.export-pdf');
        Route::delete('/hasil/all',               [HasilController::class, 'destroyAll'])->name('hasil.destroy-all');
        Route::delete('/hasil/selected',          [HasilController::class, 'destroySelected'])->name('hasil.destroy-selected');
        Route::get('/hasil/{id}',                 [HasilController::class, 'show'])->name('hasil.show');

        Route::get('/activity-log', [ActivityLogController::class, 'index'])->name('activity.index');

        // Superadmin only
        Route::middleware('superadmin')->prefix('users')->name('users.')->group(function () {
            Route::get('/',                       [SuperAdminController::class, 'index'])->name('index');
            Route::get('/create',                 [SuperAdminController::class, 'create'])->name('create');
            Route::post('/',                      [SuperAdminController::class, 'store'])->name('store');
            Route::put('/{user}/password',        [SuperAdminController::class, 'updatePassword'])->name('update-password');
            Route::delete('/{user}',              [SuperAdminController::class, 'destroy'])->name('destroy');
        });
    });
});
