<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaketFotoController;
use App\Http\Controllers\Staff\OperasionalController;
use Illuminate\Support\Facades\Route;

// Rute Publik (Tanpa Login)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [HomeController::class, 'katalog'])->name('katalog');
Route::post('/konsultasi', [HomeController::class, 'kirimPesan'])->name('konsultasi.kirim');

// Rute Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Rute Terproteksi Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
});

// Rute Terproteksi Staff (Admin & Staff)
Route::middleware(['auth', 'role:admin,staff'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/jadwal-operasional', [OperasionalController::class, 'index'])->name('jadwal');
});

// Rute CRUD Master Data Paket Foto (H9)
Route::resource('paket-foto', PaketFotoController::class);