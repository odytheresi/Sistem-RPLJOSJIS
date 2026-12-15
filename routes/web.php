<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChargerController;
use App\Http\Controllers\ChargingStationController;
use App\Http\Controllers\KeluhanController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\Pengemudi\ChargingController;
use App\Http\Controllers\Pengemudi\KeluhanController as PengemudiKeluhanController;
use App\Http\Controllers\Pengemudi\KendaraanController;
// Controller pengemudi.
// KeluhanController pengemudi diberi alias karena namanya sama dengan KeluhanController operator di atas.
use App\Http\Controllers\Pengemudi\NotifikasiController;
use App\Http\Controllers\Pengemudi\PembayaranController;
use App\Http\Controllers\Pengemudi\PengemudiAuthController;
use App\Http\Controllers\Pengemudi\RiwayatController;
use App\Http\Controllers\Pengemudi\StationController;
use App\Http\Controllers\PerbaikanController;
use App\Http\Controllers\TarifController;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Halaman awal: arahkan ke login
Route::get('/', function () {
    return redirect('/login');
});

// ===================== ADMIN =====================
Route::redirect('/admin', '/admin/dashboard');

// Login hanya satu halaman: /login
Route::redirect('/admin/login', '/login');

// Menghapus session web admin. Dipanggil admin.js saat logout atau sesi habis.
// Harus di luar grup 'auth' supaya tetap bisa diakses walau token API sudah hilang.
Route::get('/admin/keluar', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
})->name('admin.keluar');

Route::middleware(['auth', 'sesi.aktif', 'cekrole:admin'])->group(function () {
    Route::view('/admin/dashboard', 'admin.dashboard');
    Route::view('/admin/user', 'admin.user');
    Route::view('/admin/laporan', 'admin.laporan');
    Route::view('/admin/audit-log', 'admin.audit-log');
});

// ===================== LOGIN =====================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===================== OPERATOR (wajib login + role operator) =====================
Route::middleware(['auth', 'sesi.aktif', 'cekrole:operator'])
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

        // Charging station (CRUD khusus operator)
        // -> operator.station.store | update | destroy dipakai modal di halaman lokasi_stasiun
        Route::resource('station', ChargingStationController::class);

        // Keluhan: daftar, detail, ubah status, balas, dan hapus
        Route::delete('keluhan/{keluhan}', [KeluhanController::class, 'destroy'])
            ->name('keluhan.destroy');
        Route::patch('keluhan/{keluhan}/status', [KeluhanController::class, 'updateStatus'])
            ->name('keluhan.updateStatus');
        Route::patch('keluhan/{keluhan}/balas', [KeluhanController::class, 'balas'])
            ->name('keluhan.balas');
        Route::resource('keluhan', KeluhanController::class)->only(['index', 'show']);

        // Maintenance (controller/model memakai nama "perbaikan")
        Route::resource('maintenance', PerbaikanController::class)
            ->parameters(['maintenance' => 'perbaikan'])
            ->names('perbaikan');
    });

// ===================== PENGEMUDI =====================
// Login pengemudi lewat /login (AuthController::login), sama seperti admin dan operator.

// Register (belum login)
Route::get('/pengemudi/register', [PengemudiAuthController::class, 'showRegister'])
    ->name('pengemudi.register');

Route::post('/pengemudi/register', [PengemudiAuthController::class, 'register'])
    ->name('pengemudi.register.process');

// Semua fitur pengemudi (wajib login + role pengemudi)
Route::middleware(['auth', 'sesi.aktif', 'cekrole:pengemudi'])
    ->prefix('pengemudi')
    ->name('pengemudi.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', function () {
            $userId = Auth::id();

            $aktivitasTerakhir = DB::table('sesi_charger as s')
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

            $jumlahNotifikasi = Notifikasi::where('user_id', $userId)
                ->where('status_baca', false)
                ->count();

            return view('pengemudi.dashboard', compact(
                'aktivitasTerakhir',
                'jumlahNotifikasi'
            ));
        })->name('dashboard');

        // Profil
        Route::get('/profile', [PengemudiAuthController::class, 'profile'])
            ->name('profile');
        Route::get('/profile/edit', [PengemudiAuthController::class, 'editProfile'])
            ->name('profile.edit');
        Route::put('/profile', [PengemudiAuthController::class, 'updateProfile'])
            ->name('profile.update');

        // Logout Pengemudi
        Route::get('/logout', function () {
            return redirect()->route('pengemudi.dashboard')
                ->with('info', 'Silakan gunakan tombol Logout untuk keluar.');
        });

        Route::post('/logout', [PengemudiAuthController::class, 'logout'])
            ->name('logout');

        // Kendaraan
        Route::get('/kendaraan', [KendaraanController::class, 'index'])->name('kendaraan.index');
        Route::get('/kendaraan/tambah', [KendaraanController::class, 'create'])->name('kendaraan.create');
        Route::post('/kendaraan', [KendaraanController::class, 'store'])->name('kendaraan.store');
        Route::get('/kendaraan/{id}/edit', [KendaraanController::class, 'edit'])->name('kendaraan.edit');
        Route::put('/kendaraan/{id}', [KendaraanController::class, 'update'])->name('kendaraan.update');
        Route::delete('/kendaraan/{id}', [KendaraanController::class, 'destroy'])->name('kendaraan.destroy');

        // Charging
        Route::get('/charging', [ChargingController::class, 'index'])->name('charging.index');
        Route::post('/charging/mulai', [ChargingController::class, 'start'])->name('charging.start');
        Route::post('/charging/mulai-aktif', [ChargingController::class, 'mulaiCharging'])->name('charging.mulai-aktif');
        Route::post('/charging/akhiri', [ChargingController::class, 'end'])->name('charging.end');

        // Pembayaran
        Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
        Route::post('/pembayaran/{id}/bayar', [PembayaranController::class, 'bayar'])->name('pembayaran.bayar');
        Route::get('/pembayaran/{id}/bukti', [PembayaranController::class, 'bukti'])->name('pembayaran.bukti');
        Route::get('/pembayaran/{id}/scan', [PembayaranController::class, 'qr'])->name('pembayaran.qr');
        Route::post('/pembayaran/{id}/scan/konfirmasi', [PembayaranController::class, 'konfirmasiQr'])->name('pembayaran.qr.konfirmasi');
        Route::get('/pembayaran/{id}/bukti/pdf', [PembayaranController::class, 'cetakBukti'])->name('pembayaran.bukti.pdf');

        // Riwayat charging
        Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');

        // Lokasi charging station (read-only, memakai method lokasi() di ChargingStationController)
       Route::get('/operator/lokasi_stasiun', [ChargingStationController::class, 'lokasiStasiun'])
         ->name('operator.lokasi_stasiun');
        // Daftar charging station beserta charger dan konektornya
        Route::get('/station', [StationController::class, 'index'])->name('station.index');

        // Notifikasi
        Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
        Route::post('/notifikasi/{id}/baca', [NotifikasiController::class, 'baca'])->name('notifikasi.baca');
        Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');

        // Keluhan (alias karena nama class sama dengan KeluhanController operator)
        Route::get('/keluhan', [PengemudiKeluhanController::class, 'index'])->name('keluhan.index');
        Route::post('/keluhan', [PengemudiKeluhanController::class, 'store'])->name('keluhan.store');
    });
