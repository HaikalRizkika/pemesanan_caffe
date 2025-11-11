<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\DetailPenjualanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\JenisController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\AuthController;

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('home.dashboard');
    })->name('home');

    Route::resource('barang', BarangController::class);
    Route::resource('pelanggan', PelangganController::class);
    Route::resource('penjualan', PenjualanController::class);
    Route::resource('detail-penjualan', DetailPenjualanController::class);
    Route::resource('admin', AdminController::class);
    Route::get('jenis', [JenisController::class, 'index'])->name('jenis.index');
    Route::get('jenis/create', [JenisController::class, 'create'])->name('jenis.create');
    Route::post('jenis', [JenisController::class, 'store'])->name('jenis.store');
    Route::get('jenis/{jenis}', [JenisController::class, 'show'])->name('jenis.show');
    Route::get('jenis/{jenis}/edit', [JenisController::class, 'edit'])->name('jenis.edit');
    Route::put('jenis/{jenis}', [JenisController::class, 'update'])->name('jenis.update');
    Route::delete('jenis/{jenis}', [JenisController::class, 'destroy'])->name('jenis.destroy');
    Route::resource('supplier', SupplierController::class);

    // Custom routes
    Route::get('penjualan/{penjualan}/detail', [DetailPenjualanController::class, 'showPenjualan'])->name('penjualan.detail');
    Route::get('detail-penjualan/{penjualan}/print', [DetailPenjualanController::class, 'print'])->name('detail-penjualan.print');
    Route::post('penjualan/{penjualan}/update-status', [PenjualanController::class, 'updateStatus'])->name('penjualan.update-status');
    Route::post('admin/{admin}/reset-password', [AdminController::class, 'resetPassword'])->name('admin.reset-password');
});

