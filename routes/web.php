<?php

use App\Http\Controllers\AkunSayaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BudidayaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KontenController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PanenController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PesanController;
use App\Http\Controllers\PublikController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| MASYARAKAT (tanpa login)
| Dashboard Publik, Tentang Kami, Hubungi Pemilik
|--------------------------------------------------------------------------
*/
Route::get('/', [PublikController::class, 'beranda'])->name('publik.beranda');
Route::get('/tentang-kami', [PublikController::class, 'tentang'])->name('publik.tentang');
Route::get('/hubungi-pemilik', [PublikController::class, 'kontak'])->name('publik.kontak');
Route::post('/hubungi-pemilik', [PublikController::class, 'kirimPesan'])->name('publik.kirim');

/*
|--------------------------------------------------------------------------
| LOGIN (Admin & Pemilik/Pengelola)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dipakai Admin dan Pemilik/Pengelola
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/akun-saya', [AkunSayaController::class, 'edit'])->name('akun.edit');
    Route::put('/akun-saya', [AkunSayaController::class, 'update'])->name('akun.update');

    /*
    |----------------------------------------------------------------------
    | FITUR OPERASIONAL: Admin & Pemilik/Pengelola
    |----------------------------------------------------------------------
    */
    Route::middleware('role:admin,pemilik')->group(function () {
        Route::resource('budidaya', BudidayaController::class)
            ->except('show')->parameters(['budidaya' => 'budidaya']);
        Route::resource('monitoring', MonitoringController::class)
            ->except('show')->parameters(['monitoring' => 'monitoring']);
        Route::resource('panen', PanenController::class)
            ->except('show')->parameters(['panen' => 'panen']);
        Route::resource('jadwal', JadwalController::class)
            ->except('show')->parameters(['jadwal' => 'jadwal']);

        Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
        Route::get('/laporan/excel', [LaporanController::class, 'excel'])->name('laporan.excel');

        Route::get('/pesan', [PesanController::class, 'index'])->name('pesan.index');
        Route::get('/pesan/{pesan}', [PesanController::class, 'show'])->name('pesan.show');
        Route::patch('/pesan/{pesan}/tindak-lanjut', [PesanController::class, 'tindakLanjut'])->name('pesan.tindaklanjut');
        Route::delete('/pesan/{pesan}', [PesanController::class, 'destroy'])->name('pesan.destroy');
    });

    /*
    |----------------------------------------------------------------------
    | KHUSUS ADMIN: Registrasi & Kelola Akun, Konten Publik, Settings
    |----------------------------------------------------------------------
    */
    Route::middleware('role:admin')->group(function () {
        // Registrasi akun Pemilik/Pengelola dilakukan oleh Admin
        Route::get('/register', fn () => redirect()->route('users.create'))->name('register');
        Route::resource('users', UserController::class)->except('show');

        Route::get('/konten-publik', [KontenController::class, 'edit'])->name('konten.edit');
        Route::put('/konten-publik', [KontenController::class, 'update'])->name('konten.update');

        Route::get('/pengaturan', [PengaturanController::class, 'edit'])->name('pengaturan.edit');
        Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
    });
});
