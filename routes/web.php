<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\DaftarKaryawanController;
use App\Http\Controllers\DaftarBungaController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\LaporanController;

/* =====================
| REDIRECT
===================== */
Route::get('/', function () {
    return redirect()->route('login');
});

/* =====================
| AUTH
===================== */
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/* =====================
| ADMIN
===================== */
Route::middleware(['auth', 'role'])
    ->prefix('admin')
    ->group(function () {
        Route::get('/beranda', [AdminController::class, 'index'])->name('admin.beranda');

        Route::get('/daftarkaryawan', [DaftarKaryawanController::class, 'index'])->name('admin.daftarkaryawan');

        Route::get('/daftarkaryawan/create', [DaftarKaryawanController::class, 'create'])->name('admin.daftarkaryawan.create');

        Route::post('/daftarkaryawan/store', [DaftarKaryawanController::class, 'store'])->name('admin.daftarkaryawan.store');

        Route::get('/daftarkaryawan/{id}/edit', [DaftarKaryawanController::class, 'edit'])->name('admin.daftarkaryawan.edit');

        Route::put('/daftarkaryawan/{id}', [DaftarKaryawanController::class, 'update'])->name('admin.daftarkaryawan.update');

        Route::delete('/daftarkaryawan/{id}', [DaftarKaryawanController::class, 'destroy'])->name('admin.daftarkaryawan.destroy');

        Route::resource('/daftarbunga', DaftarBungaController::class)->parameters(['daftarbunga' => 'flower']);
        Route::get('/laporan/penjualan', [LaporanController::class, 'penjualan'])->name('admin.laporan.penjualan');
    });

/* =====================
| KARYAWAN
===================== */
Route::middleware(['auth', 'role'])
    ->prefix('karyawan')
    ->group(function () {
        Route::get('/beranda', [KaryawanController::class, 'index'])->name('karyawan.beranda');
    });

/* =====================
| PESANAN (ADMIN & KARYAWAN)
===================== */
Route::middleware(['auth'])
    ->prefix('panel')
    ->group(function () {
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');

        Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');

        Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

        Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])->name('orders.edit');

        Route::put('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');

        Route::put('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
        Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
    });
