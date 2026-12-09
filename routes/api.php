<?php

use App\Http\Controllers\Api\BudidayaApiController;
use App\Http\Controllers\Api\JadwalApiController;
use App\Http\Controllers\Api\MonitoringApiController;
use App\Http\Controllers\Api\PanenApiController;
use App\Http\Controllers\Api\UserApiController;
use Illuminate\Support\Facades\Route;

// Manajemen User - Angelie
Route::get('/users', [UserApiController::class, 'index']);
Route::get('/users/{id}', [UserApiController::class, 'show']);

// Data Budidaya - Lutfi
Route::get('/budidaya', [BudidayaApiController::class, 'index']);
Route::get('/budidaya/{id}', [BudidayaApiController::class, 'show']);

// Monitoring pH, PPM/TDS, Suhu - Khairamadhan
Route::get('/monitoring', [MonitoringApiController::class, 'index']);
Route::get('/monitoring/{id}', [MonitoringApiController::class, 'show']);

// Data Panen - Ahmad Syakir
Route::get('/panen', [PanenApiController::class, 'index']);
Route::get('/panen/{id}', [PanenApiController::class, 'show']);

// Kalender Penjadwalan
Route::get('/jadwal', [JadwalApiController::class, 'index']);
Route::get('/jadwal/{id}', [JadwalApiController::class, 'show']);
