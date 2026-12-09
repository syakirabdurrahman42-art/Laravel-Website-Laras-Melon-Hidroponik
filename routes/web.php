<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BudidayaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\PanenController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::view('/beranda', 'beranda')->name('beranda');

    Route::middleware('role:pemilik,admin')->group(function () {
        Route::resource('monitoring', MonitoringController::class)->parameters(['monitoring' => 'monitoring'])->except('show');
        Route::resource('produk', ProdukController::class)->parameters(['produk' => 'produk'])->except('show');
        Route::resource('budidaya', BudidayaController::class)->parameters(['budidaya' => 'budidaya'])->except('show');
        Route::resource('panen', PanenController::class)->parameters(['panen' => 'panen'])->except('show');
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    });
});
