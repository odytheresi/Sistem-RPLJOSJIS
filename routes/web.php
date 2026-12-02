<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChargerController;
use App\Http\Controllers\KeluhanController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\PerbaikanController;
use App\Http\Controllers\TarifController;
use Illuminate\Support\Facades\Route;

// Controller pengemudi.
// KeluhanController pengemudi diberi alias karena namanya sama dengan KeluhanController operator di atas.
use App\Http\Controllers\Pengemudi\PengemudiAuthController;
use App\Http\Controllers\Pengemudi\KendaraanController;
use App\Http\Controllers\Pengemudi\ChargingController;
use App\Http\Controllers\Pengemudi\PembayaranController;
use App\Http\Controllers\Pengemudi\RiwayatController;
use App\Http\Controllers\Pengemudi\StationController;
use App\Http\Controllers\Pengemudi\LokasiController;
use App\Http\Controllers\Pengemudi\NotifikasiController;
use App\Http\Controllers\Pengemudi\KeluhanController as PengemudiKeluhanController;

// Halaman awal: arahkan ke login
Route::get('/', function () {
    return redirect('/login');
});

// ===================== ADMIN =====================
Route::redirect('/admin', '/admin/dashboard');

Route::view('/admin/login',     'admin.login');
Route::view('/admin/dashboard', 'admin.dashboard');
Route::view('/admin/user', 'admin.user');
Route::view('/admin/laporan',   'admin.laporan');
Route::view('/admin/audit-log', 'admin.audit-log');

// ===================== LOGIN =====================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===================== OPERATOR (wajib login + role operator) =====================
Route::middleware(['auth', 'cekrole:operator'])
    ->prefix('operator')
    ->name('operator.')
    ->group(function () {

        // Dashboard & lokasi stasiun
        Route::get('dashboard', [OperatorController::class, 'index'])
            ->name('dashboard');
        Route::get('lokasi_stasiun', [OperatorController::class, 'lokasiStasiun'])
            ->name('lokasi_stasiun');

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

// =====================================================================
// ===================== PENGEMUDI (dari fitur-pengemudi-final) ========
// =====================================================================

// Register Pengemudi
Route::get('/pengemudi/register', [PengemudiAuthController::class, 'showRegister'])
    ->name('pengemudi.register');

Route::post('/pengemudi/register', [PengemudiAuthController::class, 'register'])
    ->name('pengemudi.register.process');

// Login Pengemudi
Route::get('/pengemudi/login', [PengemudiAuthController::class, 'showLogin'])
    ->name('pengemudi.login');

Route::post('/pengemudi/login', [PengemudiAuthController::class, 'login'])
    ->name('pengemudi.login.process');

// Dashboard Pengemudi
// Mengambil informasi sesi, kendaraan, charger, stasiun, dan status pembayaran jika transaksi tersedia.
Route::get('/pengemudi/dashboard', function () {
    $userId = \Illuminate\Support\Facades\Auth::guard('pengemudi')->id();

    $aktivitasTerakhir = \Illuminate\Support\Facades\DB::table('sesi_charger as s')
        ->leftJoin('kendaraans as k', 's.id_kendaraan', '=', 'k.id_kendaraan')
        ->leftJoin('charger as c', 's.id_charger', '=', 'c.id_charger')
        ->leftJoin('charging_station as st', 'c.id_station', '=', 'st.id_station')
        ->leftJoin('transaksi as t', 's.id_sesi', '=', 't.id_sesi')
        
        ->where('s.id_user', $userId)
        ->select(
            's.*',
            'k.merk',
            'k.model',
            'k.no_plat',
            'c.kd_charger',
            'st.nama_st',
            't.status_byr'
        )
        ->orderByDesc('s.wkt_mulai')
        ->first();

  
    $jumlahNotifikasi = \App\Models\Notifikasi::where('id_user', $userId)
        ->where('status_baca', false)
        ->count();

    return view('pengemudi.dashboard', compact(
        'aktivitasTerakhir',
        'jumlahNotifikasi'
    ));
})
    ->middleware('pengemudi.auth')
    ->name('pengemudi.dashboard');

// Profile Pengemudi
Route::get('/pengemudi/profile', [PengemudiAuthController::class, 'profile'])
    ->middleware('pengemudi.auth')
    ->name('pengemudi.profile');

// Edit Profile Pengemudi
Route::get('/pengemudi/profile/edit', [PengemudiAuthController::class, 'editProfile'])
    ->middleware('pengemudi.auth')
    ->name('pengemudi.profile.edit');

Route::put('/pengemudi/profile', [PengemudiAuthController::class, 'updateProfile'])
    ->middleware('pengemudi.auth')
    ->name('pengemudi.profile.update');

// Logout Pengemudi
Route::post('/pengemudi/logout', [PengemudiAuthController::class, 'logout'])
    ->name('pengemudi.logout');

// Fitur pengemudi (wajib login pengemudi)
Route::middleware('pengemudi.auth')->prefix('pengemudi')->name('pengemudi.')->group(function () {

    // Kendaraan
    Route::get('/kendaraan', [KendaraanController::class, 'index'])
        ->name('kendaraan.index');

    Route::get('/kendaraan/tambah', [KendaraanController::class, 'create'])
        ->name('kendaraan.create');

    Route::post('/kendaraan', [KendaraanController::class, 'store'])
        ->name('kendaraan.store');

    Route::get('/kendaraan/{id}/edit', [KendaraanController::class, 'edit'])
        ->name('kendaraan.edit');

    Route::put('/kendaraan/{id}', [KendaraanController::class, 'update'])
        ->name('kendaraan.update');

    Route::delete('/kendaraan/{id}', [KendaraanController::class, 'destroy'])
        ->name('kendaraan.destroy');

    // Charging
    Route::get('/charging', [ChargingController::class, 'index'])
        ->name('charging.index');

    // Memulai sesi charging
    Route::post('/charging/mulai', [ChargingController::class, 'start'])
        ->name('charging.start');

    Route::post('/charging/mulai-aktif', [ChargingController::class, 'mulaiCharging'])
        ->name('charging.mulai-aktif');

    // Mengakhiri sesi charging
    Route::post('/charging/akhiri', [ChargingController::class, 'end'])
        ->name('charging.end');

    // Pembayaran
    Route::get('/pembayaran', [PembayaranController::class, 'index'])
        ->name('pembayaran.index');

    Route::post('/pembayaran/{id}/bayar', [PembayaranController::class, 'bayar'])
        ->name('pembayaran.bayar');

    Route::get('/pembayaran/{id}/bukti', [PembayaranController::class, 'bukti'])
        ->name('pembayaran.bukti');

    // Pembayaran QRIS dengan kamera scanner
    Route::get('/pembayaran/{id}/scan', [PembayaranController::class, 'qr'])
        ->name('pembayaran.qr');

    Route::post('/pembayaran/{id}/scan/konfirmasi', [PembayaranController::class, 'konfirmasiQr'])
        ->name('pembayaran.qr.konfirmasi');

    // Download PDF bukti pembayaran
    Route::get('/pembayaran/{id}/bukti/pdf', [PembayaranController::class, 'cetakBukti'])
        ->name('pembayaran.bukti.pdf');

    // Riwayat charging
    Route::get('/riwayat', [RiwayatController::class, 'index'])
        ->name('riwayat.index');

    // Lokasi charging station
    Route::get('/location', [LokasiController::class, 'index'])
        ->name('location.index');

    // Daftar charging station
    Route::get('/station', [StationController::class, 'index'])
        ->name('station.index');

    // Notifikasi
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])
        ->name('notifikasi.index');

    Route::post('/notifikasi/{id}/baca', [NotifikasiController::class, 'baca'])
        ->name('notifikasi.baca');

    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])
        ->name('notifikasi.baca-semua');

    // Keluhan (memakai alias karena nama class sama dengan KeluhanController operator)
    Route::get('/keluhan', [PengemudiKeluhanController::class, 'index'])
        ->name('keluhan.index');

    Route::post('/keluhan', [PengemudiKeluhanController::class, 'store'])
        ->name('keluhan.store');
});