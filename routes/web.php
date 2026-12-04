<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChargerController;
use App\Http\Controllers\TarifController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\PerbaikanController;
use App\Http\Controllers\KeluhanController;
use App\Http\Controllers\ChargingStationController;

Route::get('/', function () {
    return redirect('/login');
});

// Halaman login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Dashboard Operator (Wajib ada agar route('operator.dashboard') tidak error)
Route::get('/operator/dashboard', [OperatorController::class, 'index'])->name('operator.dashboard');

// Halaman Detail Lokasi Stasiun
Route::get('/operator/lokasi_stasiun', [OperatorController::class, 'lokasiStasiun'])->name('operator.lokasi_stasiun');

// ===================== MENU OPERATOR =====================
Route::prefix('operator')->name('operator.')->group(function () {

    // Lokasi / Charging Station (tambah, edit, hapus lewat modal di halaman lokasi_stasiun)
    // -> operator.station.store | operator.station.update | operator.station.destroy
    Route::resource('station', ChargingStationController::class)
        ->only(['store', 'update', 'destroy']);

    // Tarif
    Route::resource('tarif', TarifController::class)->except('show');

    // Charger (route updateStatus ditulis sebelum resource)
    Route::patch('charger/{charger}/status', [ChargerController::class, 'updateStatus'])
        ->name('charger.updateStatus');
    Route::resource('charger', ChargerController::class);

    // Keluhan: daftar, detail, dan ubah status
    Route::patch('keluhan/{keluhan}/status', [KeluhanController::class, 'updateStatus'])
        ->name('keluhan.updateStatus');
    Route::resource('keluhan', KeluhanController::class)->only(['index', 'show']);

    // Maintenance (controller/model memakai nama "perbaikan")
    Route::resource('maintenance', PerbaikanController::class)
        ->parameters(['maintenance' => 'perbaikan'])
        ->names('perbaikan');
});