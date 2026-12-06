<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Pengemudi\PengemudiAuthController;
use App\Http\Controllers\Pengemudi\KendaraanController;
use App\Http\Controllers\Pengemudi\ChargingController;
use App\Http\Controllers\Pengemudi\PembayaranController;
use App\Http\Controllers\Pengemudi\RiwayatController;
use App\Http\Controllers\Pengemudi\StationController;
use App\Http\Controllers\Pengemudi\LokasiController;
use App\Http\Controllers\Pengemudi\NotifikasiController;
use App\Http\Controllers\Pengemudi\KeluhanController;

// Route::get('/', function () {
//     return view('welcome');
// });

// =========================
// ROUTE ADMIN
// =========================

Route::get('/admin/login', function () {
    return view('admin.login');
});

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
});


// =========================
// ROUTE PENGEMUDI
// =========================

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
//Route ini mengambil informasi sesi, kendaraan, charger, stasiun, dan status pembayaran jika transaksi tersedia.
// Dashboard Pengemudi
Route::get('/pengemudi/dashboard', function () {
    $userId = \Illuminate\Support\Facades\Auth::guard('pengemudi')->id();
    // Jumlah kendaraan milik Pengemudi
    $jumlahKendaraan = \Illuminate\Support\Facades\DB::table('kendaraans')
        ->where('user_id', $userId)
        ->count();

    // Total sesi charging Pengemudi
    $totalCharging = \Illuminate\Support\Facades\DB::table('sesi_charger')
        ->where('user_id', $userId)
        ->count();

    // Jumlah stasiun charging
    $jumlahStation = \Illuminate\Support\Facades\DB::table('charging_station')
        ->count();

    // Jumlah charger yang terdaftar
    $jumlahCharger = \Illuminate\Support\Facades\DB::table('charger')
        ->count();

    // Total keluhan yang dikirim Pengemudi
    $totalKeluhan = \Illuminate\Support\Facades\DB::table('keluhan')
        ->where('user_id', $userId)
        ->count();

    // Jumlah notifikasi yang belum dibaca
    $jumlahNotifikasi = \App\Models\Notifikasi::where('user_id', $userId)
        ->where('status_baca', false)
        ->count();

    // Aktivitas charging terakhir
    $aktivitasTerakhir = \Illuminate\Support\Facades\DB::table('sesi_charger as s')
        ->leftJoin('kendaraans as k', 's.id_kendaraan', '=', 'k.id_kendaraan')
        ->leftJoin('charger as c', 's.id_charger', '=', 'c.id_charger')
        ->leftJoin('charging_station as st', 'c.id_station', '=', 'st.id_station')
        ->leftJoin('transaksi as t', 's.id_sesi', '=', 't.id_sesi')
        ->where('s.user_id', $userId)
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
    return view('pengemudi.dashboard', compact(
        'jumlahKendaraan',
        'totalCharging',
        'jumlahStation',
        'jumlahCharger',
        'totalKeluhan',
        'jumlahNotifikasi',
        'aktivitasTerakhir'
    ));
})->middleware('pengemudi.auth')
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


// =========================
// ROUTE PENGEMUDI
// =========================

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
    // Memulai sesi Charging
    Route::post('/charging/mulai', [ChargingController::class, 'start'])
        ->name('charging.start');
    Route::post('/charging/mulai-aktif', [ChargingController::class, 'mulaiCharging'])
        ->name('charging.mulai-aktif');
    // Mengakhiri sesi Charging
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
        
    // Route untuk download PDF
    Route::get('/pembayaran/{id}/bukti/pdf', [PembayaranController::class, 'cetakBukti'])
        ->name('pembayaran.bukti.pdf');

    // Riwayat Charging
    Route::get('/riwayat', [RiwayatController::class, 'index'])
        ->name('riwayat.index');

    // Lokasi Charging Station
    Route::get('/location', [LokasiController::class, 'index'])
        ->name('location.index');

    // Daftar Charging Station
    Route::get('/station', [StationController::class, 'index'])
        ->name('station.index');

    // Notifikasi
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])
        ->name('notifikasi.index');

    Route::post('/notifikasi/{id}/baca', [NotifikasiController::class, 'baca'])
        ->name('notifikasi.baca');

    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])
        ->name('notifikasi.baca-semua');

    //Keluhan
    Route::get('/keluhan', [KeluhanController::class, 'index'])
    ->name('keluhan.index');

    Route::post('/keluhan', [KeluhanController::class, 'store'])
        ->name('keluhan.store');
});

