<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Staff\OperasionalController;
use App\Http\Controllers\VisitorLogController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Publik (Tanpa Login)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [HomeController::class, 'katalog'])->name('katalog');

Route::middleware('throttle:20,1')->group(function () {
    Route::post('/konsultasi', [HomeController::class, 'kirimPesan'])->name('konsultasi.kirim');
    Route::get('/visitor-logs/create', [VisitorLogController::class, 'create'])->name('visitor-logs.create');
    Route::post('/visitor-logs', [VisitorLogController::class, 'store'])->name('visitor-logs.store');
});

/*
|--------------------------------------------------------------------------
| Rute Autentikasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.process');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Rute Terproteksi (Admin & Staff via Gate/Policy)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Admin Area
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('can:access-admin')
        ->group(function () {
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        });

    // Master Data Collections (Galeri / Informasi Sejarah)
    Route::resource('collections', CollectionController::class)
        ->middleware('can:manage-collections');

    // Daftar Visitor Logs (Admin / Petugas Berwenang)
    Route::get('/visitor-logs', [VisitorLogController::class, 'index'])
        ->name('visitor-logs.index')
        ->middleware('can:view-visitor-logs');

    // Staff Area (Diakses Admin & Staff melalui Gate/Policy)
    Route::prefix('staff')
        ->name('staff.')
        ->middleware('can:access-staff')
        ->group(function () {
            Route::get('/jadwal-operasional', [OperasionalController::class, 'index'])->name('jadwal');
        });
});