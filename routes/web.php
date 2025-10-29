<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransaksiController;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin
    Route::middleware('role:administrator')->group(function () {
        Route::resource('mejas', MejaController::class);
       
    });

    // Waiter
    Route::middleware('role:waiter')->group(function () {
        Route::resource('menus', MenuController::class);
        Route::resource('pesanans', PesananController::class);
    });

    // Kasir
    Route::middleware('role:kasir')->group(function () {
        Route::resource('transaksis', TransaksiController::class);
    });

    // Owner
    

    Route::middleware(['auth', 'role:administrator,waiter'])->group(function () {
    Route::resource('menus', MenuController::class);
    Route::get('/pesanans/cetak', [App\Http\Controllers\PesananController::class, 'cetak'])->name('pesanans.cetak');


    Route::middleware(['auth', 'role:waiter,administrator'])->group(function () {
    Route::resource('pesanans', PesananController::class);

    
});

});
});

// Cetak pesanan
Route::get('/pesanans/cetak', [App\Http\Controllers\PesananController::class, 'cetak'])->name('pesanans.cetak');

// Cetak transaksi
// Cetak transaksi
// Kasir

Route::get('/transaksi/{id}/struk', [TransaksiController::class, 'cetakStruk'])
    ->name('transaksi.struk');


// Cetak laporan owner

Route::middleware(['auth', 'role:owner,kasir,waiter'])->group(function () {
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetakPdf'])->name('laporan.cetak');
});
