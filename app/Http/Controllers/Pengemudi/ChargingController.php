<?php

namespace App\Http\Controllers\Pengemudi;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\TipeKonektor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChargingController extends Controller
{
    // ==========================================
    // BANTUAN
    // ==========================================

    /** id_pengemudi milik akun yang login (kendaraan terhubung ke pengemudi, bukan ke user). */
    private function idPengemudi(): ?int
    {
        $id = DB::table('pengemudi')->where('id_user', Auth::id())->value('id_pengemudi');

        return $id ? (int) $id : null;
    }

    /** Tabel tarifs memakai kolom id & harga_per_kWh; di sini diberi alias agar cocok dengan view. */
    private function tarifQuery()
    {
        return DB::table('tarifs')->select(
            'id as id_tarif',
            'id_charger',
            'berlaku_mulai',
            'harga_per_kWh as harga_per_kwh'
        );
    }

    /** Tarif yang sedang berlaku untuk satu charger (berlaku_mulai kosong dianggap sudah berlaku). */
    private function tarifBerlaku($idCharger)
    {
        return $this->tarifQuery()
            ->where('id_charger', $idCharger)
            ->where(function ($q) {
                $q->whereNull('berlaku_mulai')
                  ->orWhere('berlaku_mulai', '<=', now()->toDateString());
            })
            ->orderByDesc('berlaku_mulai')
            ->orderByDesc('id')
            ->first();
    }

    // ==========================================
    // HALAMAN UTAMA CHARGING
    // ==========================================
    public function index()
    {
        $userId = Auth::id();
        if (!$userId) {
            return redirect()->route('login');
        }

        // Kendaraan milik pengemudi.
        // Kendaraan tidak terhubung ke tipe konektor. Pengemudi memilih sendiri
        // tipe konektor yang cocok lewat filter di halaman Charging.
        $kendaraans = DB::table('kendaraan')
            ->where('id_pengemudi', $this->idPengemudi())
            ->get();

        // Daftar tipe konektor untuk dropdown filter
        $tipeKonektors = DB::table('tipe_konektor')
            ->select('id_konektor', 'nama_konektor as nm_konektor', 'jenis_charging')
            ->orderBy('nama_konektor')
            ->get();

        // Charger yang tersedia
        $chargers = DB::table('charger as c')
            ->join('charging_station as st', 'c.id_station', '=', 'st.id_station')
            ->join('tipe_konektor as tk', 'c.id_konektor', '=', 'tk.id_konektor')
            ->where('c.status', 'tersedia')
            ->whereRaw('LOWER(st.status) = ?', ['aktif'])
            ->select(
                'c.id_charger',
                'c.id_station',
                'c.id_konektor',
                'c.kd_charger',
                'c.daya_maks',
                'c.status',
                'st.nama_st',
                'st.alamat',
                'tk.nama_konektor as nm_konektor',
                'tk.jenis_charging'
            )
            ->get();
        foreach ($chargers as $charger) {
            $charger->tarif = $this->tarifBerlaku($charger->id_charger);
            $charger->sedang_digunakan = DB::table('sesi_charger')
                ->where('id_charger', $charger->id_charger)
                ->where('status', 'berlangsung')
                ->exists();
        }
        // Charger tanpa tarif tidak ditampilkan (tidak bisa dihitung biayanya)
        $chargers = $chargers->filter(fn ($c) => $c->tarif)->values();

        // 1. Sesi yang sedang berlangsung
        $sesiAktif = DB::table('sesi_charger')
            ->where('id_user', $userId)
            ->where('status', 'berlangsung')
            ->orderByDesc('id_sesi')
            ->first();

        // 2. Sesi yang sudah dibayar tetapi belum dimulai
        $sesiMenungguMulai = DB::table('sesi_charger as s')
            ->join('transaksi as t', 's.id_sesi', '=', 't.id_sesi')
            ->where('s.id_user', $userId)
            ->where('s.status', 'menunggu')
            ->where('t.status_byr', 'berhasil')
            ->select(
                's.*',
                't.id_transaksi',
                't.mtd_bayar',
                't.jumlah',
                't.status_byr'
            )
            ->orderByDesc('s.id_sesi')
            ->first();

        // 3. Sesi yang belum dibayar
        $sesiMenungguBayar = DB::table('sesi_charger as s')
            ->join('transaksi as t', 's.id_sesi', '=', 't.id_sesi')
            ->where('s.id_user', $userId)
            ->where('s.status', 'menunggu')
            ->where('t.status_byr', 'menunggu')
            ->select(
                's.*',
                't.id_transaksi',
                't.mtd_bayar',
                't.jumlah',
                't.status_byr'
            )
            ->orderByDesc('s.id_sesi')
            ->first();

        return view('pengemudi.charging.index', compact(
            'kendaraans',
            'tipeKonektors',
            'chargers',
            'sesiAktif',
            'sesiMenungguMulai',
            'sesiMenungguBayar'
        ));
    }

    // ==========================================
    // MEMULAI CHARGING
    // ==========================================
    public function start(Request $request)
    {
        $request->validate([
            'id_kendaraan' => 'required|integer',
            'id_charger'   => 'required|integer',
            'energi_pakai' => 'required|numeric|min:0.01',
        ], [
            'id_kendaraan.required' => 'Silakan pilih kendaraan terlebih dahulu.',
            'id_kendaraan.integer'  => 'Kendaraan tidak valid.',
            'id_charger.required'   => 'Silakan pilih stasiun dan konektor terlebih dahulu.',
            'id_charger.integer'    => 'Charger tidak valid.',
            'energi_pakai.required' => 'Jumlah kWh wajib diisi.',
            'energi_pakai.numeric'  => 'Jumlah kWh harus berupa angka.',
            'energi_pakai.min'      => 'Jumlah kWh minimal :min kWh.',
        ]);
        $userId = Auth::id();

        // Cek kendaraan milik pengemudi
        $kendaraan = DB::table('kendaraan')
            ->where('id_kendaraan', $request->id_kendaraan)
            ->where('id_pengemudi', $this->idPengemudi())
            ->first();
        if (!$kendaraan) {
            return back()->withErrors([
                'id_kendaraan' => 'Kendaraan tidak valid.'
            ])->withInput();
        }

        // Batas kWh = kapasitas baterai kendaraan yang dipilih
        $kapasitas = (float) $kendaraan->kapasitas_baterai;
        if ($kapasitas > 0 && (float) $request->energi_pakai > $kapasitas) {
            return back()->withErrors([
                'energi_pakai' => 'Jumlah kWh melebihi kapasitas baterai kendaraan. Maksimal '
                    . number_format($kapasitas, 2, ',', '.') . ' kWh.'
            ])->withInput();
        }

        // Cek charger dan station
        $charger = DB::table('charger as c')
            ->join('charging_station as st', 'c.id_station', '=', 'st.id_station')
            ->where('c.id_charger', $request->id_charger)
            ->where('c.status', 'tersedia')
            ->whereRaw('LOWER(st.status) = ?', ['aktif'])
            ->select('c.*', 'st.nama_st')
            ->first();
        if (!$charger) {
            return back()->withErrors([
                'id_charger' => 'Charger tidak tersedia.'
            ])->withInput();
        }

        // Cek sesi yang benar-benar sedang berlangsung
        $sesiAktif = DB::table('sesi_charger')
            ->where('id_user', $userId)
            ->where('status', 'berlangsung')
            ->exists();
        if ($sesiAktif) {
            return back()->withErrors([
                'charging' => 'Anda masih memiliki sesi charging yang berlangsung.'
            ])->withInput();
        }

        // Cek sesi yang sudah dibayar tetapi belum dimulai
        $sesiSudahDibayar = DB::table('sesi_charger as s')
            ->join('transaksi as t', 's.id_sesi', '=', 't.id_sesi')
            ->where('s.id_user', $userId)
            ->where('s.status', 'menunggu')
            ->where('t.status_byr', 'berhasil')
            ->exists();
        if ($sesiSudahDibayar) {
            return back()->withErrors([
                'charging' => 'Pembayaran sudah berhasil. Silakan lanjutkan charging.'
            ])->withInput();
        }

        // Cek apakah charger sedang digunakan
        $chargerDigunakan = DB::table('sesi_charger')
            ->where('id_charger', $charger->id_charger)
            ->where('status', 'berlangsung')
            ->exists();
        if ($chargerDigunakan) {
            return back()->withErrors([
                'id_charger' => 'Charger sedang digunakan.'
            ])->withInput();
        }

        // Ambil tarif yang berlaku untuk charger ini
        $tarif = $this->tarifBerlaku($charger->id_charger);
        if (!$tarif) {
            return back()->withErrors([
                'id_charger' => 'Tarif charger belum tersedia.'
            ])->withInput();
        }
        $energi = (float) $request->energi_pakai;
        $hargaPerKwh = (float) $tarif->harga_per_kwh;
        $estimasi = round($energi * $hargaPerKwh, 2);

        // Perbarui sesi lama jika belum dibayar.
        // Jika belum ada, buat sesi dan transaksi baru.
        $idTransaksi = DB::transaction(function () use (
            $userId,
            $charger,
            $kendaraan,
            $tarif,
            $energi,
            $estimasi
        ) {
            $sesiLama = DB::table('sesi_charger as s')
                ->join('transaksi as t', 's.id_sesi', '=', 't.id_sesi')
                ->where('s.id_user', $userId)
                ->where('s.status', 'menunggu')
                ->where('t.status_byr', 'menunggu')
                ->orderByDesc('s.id_sesi')
                ->select('s.id_sesi', 't.id_transaksi')
                ->lockForUpdate()
                ->first();
            if ($sesiLama) {
                DB::table('sesi_charger')
                    ->where('id_sesi', $sesiLama->id_sesi)
                    ->update([
                        'id_charger'   => $charger->id_charger,
                        'id_kendaraan' => $kendaraan->id_kendaraan,
                        'id_tarif'     => $tarif->id_tarif,
                        'energi_pakai' => $energi,
                        'total_bayar'  => $estimasi,
                    ]);
                DB::table('transaksi')
                    ->where('id_transaksi', $sesiLama->id_transaksi)
                    ->update([
                        'jumlah'    => $estimasi,
                        'mtd_bayar' => 'Belum dipilih',
                    ]);
                return $sesiLama->id_transaksi;
            }
            $idSesi = DB::table('sesi_charger')->insertGetId([
                'id_user'      => $userId,
                'id_charger'   => $charger->id_charger,
                'id_kendaraan' => $kendaraan->id_kendaraan,
                'id_tarif'     => $tarif->id_tarif,
                'wkt_mulai'    => now(),
                'energi_pakai' => $energi,
                'durasi'       => 0,
                'total_bayar'  => $estimasi,
                'status'       => 'menunggu',
            ]);
            return DB::table('transaksi')->insertGetId([
                'id_sesi'    => $idSesi,
                'mtd_bayar'  => 'Belum dipilih',
                'jumlah'     => $estimasi,
                'status_byr' => 'menunggu',
                'wkt_byr'    => now(),
            ]);
        });
        return redirect()->route('pengemudi.pembayaran.index', [
            'id' => $idTransaksi
        ])->with('success',
            'Rincian tagihan berhasil diperbarui. Silakan lakukan pembayaran.'
        );
    }

    // ==========================================
    // MENGAKHIRI CHARGING DAN MENGHITUNG BIAYA
    // ==========================================
    public function end(Request $request)
    {
        $request->validate([
            'energi_terisi' => 'required|numeric|min:0',
        ], [
            'energi_terisi.required' => 'Data energi terisi tidak ditemukan.',
            'energi_terisi.numeric'  => 'Data energi terisi harus berupa angka.',
            'energi_terisi.min'      => 'Data energi terisi tidak boleh negatif.',
        ]);
        $userId = Auth::id();

        // Ambil sesi charging yang sedang berlangsung
        $sesi = DB::table('sesi_charger')
            ->where('id_user', $userId)
            ->where('status', 'berlangsung')
            ->orderByDesc('id_sesi')
            ->first();
        if (!$sesi) {
            return back()->withErrors([
                'charging' => 'Tidak ada sesi charging yang sedang berlangsung.'
            ]);
        }

        // Pastikan pembayaran sesi sudah berhasil
        $transaksi = DB::table('transaksi')
            ->where('id_sesi', $sesi->id_sesi)
            ->where('status_byr', 'berhasil')
            ->first();
        if (!$transaksi) {
            return back()->withErrors([
                'charging' => 'Pembayaran sesi belum berhasil.'
            ]);
        }

        // Ambil tarif yang dipakai sesi ini
        $tarif = $this->tarifQuery()
            ->where('id', $sesi->id_tarif)
            ->first();
        if (!$tarif) {
            return back()->withErrors([
                'charging' => 'Data tarif tidak ditemukan.'
            ]);
        }
        $energi = (float) $request->energi_terisi;
        $targetEnergi = (float) $sesi->energi_pakai;

        // Validasi energi aktual (toleransi pembulatan 0,01 kWh)
        if ($energi > $targetEnergi + 0.01) {
            return back()->withErrors([
                'charging' => 'Energi terisi tidak boleh melebihi target.'
            ]);
        }
        $energi = min($energi, $targetEnergi);

        $waktuSelesai = now();
        $detik = Carbon::parse($sesi->wkt_mulai)->diffInSeconds($waktuSelesai, true);
        $durasi = max(1, (int) ceil($detik / 60));

        // Hitung biaya berdasarkan energi aktual
        $hargaPerKwh = (float) $tarif->harga_per_kwh;
        $totalBayar = round($energi * $hargaPerKwh, 2);

        // Hitung selisih pembayaran (simulasi pengembalian)
        $pembayaranAwal = (float) $transaksi->jumlah;
        $selisih = max(0, round($pembayaranAwal - $totalBayar, 2));

        DB::transaction(function () use (
            $sesi,
            $waktuSelesai,
            $energi,
            $durasi,
            $totalBayar,
            $userId,
            $selisih
        ) {
            // Update sesi charging
            DB::table('sesi_charger')
                ->where('id_sesi', $sesi->id_sesi)
                ->update([
                    'wkt_selesai'  => $waktuSelesai,
                    'energi_pakai' => $energi,
                    'durasi'       => $durasi,
                    'total_bayar'  => $totalBayar,
                    'status'       => 'selesai',
                ]);

            // Charger kembali tersedia
            DB::table('charger')
                ->where('id_charger', $sesi->id_charger)
                ->where('status', 'digunakan')
                ->update(['status' => 'tersedia']);

            // Tidak membuat transaksi baru.
            // Pembayaran awal tetap tercatat pada tabel transaksi.

            $isiNotifikasi = 'Sesi charging telah selesai. Energi terisi: '
                . number_format($energi, 2, ',', '.') . ' kWh. '
                . 'Biaya berdasarkan energi aktual: Rp '
                . number_format($totalBayar, 0, ',', '.') . '.';
            if ($selisih > 0) {
                $isiNotifikasi .= ' Selisih pembayaran sebesar Rp '
                    . number_format($selisih, 0, ',', '.')
                    . ' merupakan simulasi pengembalian dana.';
            }
            $isiNotifikasi .= ' Detail sesi dapat dilihat di menu Riwayat.';

            Notifikasi::create([
                'id_user'     => $userId,
                'jenis'       => 'charging',
                'judul'       => 'Charging Selesai',
                'isi'         => $isiNotifikasi,
                'status_baca' => false,
                'waktu'       => $waktuSelesai,
            ]);
        });

        return redirect()->route('pengemudi.charging.index')
            ->with('success', 'Charging selesai. Status dan detail sesi dapat dilihat di menu Riwayat.')
            ->with('receipt', [
                'id_sesi'     => $sesi->id_sesi,
                'energi'      => $energi,
                'tarif'       => $hargaPerKwh,
                'durasi'      => $durasi,
                'total_bayar' => $totalBayar,
            ]);
    }

    // ==========================================
    // MULAI CHARGING SETELAH DIBAYAR
    // ==========================================
    public function mulaiCharging(Request $request)
    {
        $request->validate([
            'id_sesi' => 'required|integer',
        ], [
            'id_sesi.required' => 'Sesi charging tidak ditemukan.',
            'id_sesi.integer'  => 'Sesi charging tidak valid.',
        ]);
        $userId = Auth::id();

        // Pastikan sesi milik pengemudi dan sudah dibayar
        $sesi = DB::table('sesi_charger as s')
            ->join('transaksi as t', 's.id_sesi', '=', 't.id_sesi')
            ->where('s.id_sesi', $request->id_sesi)
            ->where('s.id_user', $userId)
            ->where('s.status', 'menunggu')
            ->where('t.status_byr', 'berhasil')
            ->select('s.*', 't.status_byr')
            ->first();
        if (!$sesi) {
            return back()->withErrors([
                'charging' => 'Sesi tidak ditemukan atau belum dibayar.'
            ]);
        }

        // Pastikan pengemudi tidak memiliki sesi lain yang berlangsung
        $sesiLain = DB::table('sesi_charger')
            ->where('id_user', $userId)
            ->where('status', 'berlangsung')
            ->exists();
        if ($sesiLain) {
            return back()->withErrors([
                'charging' => 'Anda masih memiliki sesi charging yang berlangsung.'
            ]);
        }

        // Pastikan charger masih tersedia dan station masih aktif
        $chargerAktif = DB::table('charger as c')
            ->join('charging_station as st', 'c.id_station', '=', 'st.id_station')
            ->where('c.id_charger', $sesi->id_charger)
            ->where('c.status', 'tersedia')
            ->whereRaw('LOWER(st.status) = ?', ['aktif'])
            ->exists();
        if (!$chargerAktif) {
            return back()->withErrors([
                'charging' => 'Charger atau station sudah tidak tersedia.'
            ]);
        }

        // Cek apakah charger sedang digunakan sesi lain
        $chargerDigunakan = DB::table('sesi_charger')
            ->where('id_charger', $sesi->id_charger)
            ->where('status', 'berlangsung')
            ->where('id_sesi', '!=', $sesi->id_sesi)
            ->exists();
        if ($chargerDigunakan) {
            return back()->withErrors([
                'charging' => 'Charger sedang digunakan oleh pengemudi lain.'
            ]);
        }

        // Mulai sesi charging dan tandai charger sedang digunakan
        DB::transaction(function () use ($sesi) {
            DB::table('sesi_charger')
                ->where('id_sesi', $sesi->id_sesi)
                ->where('status', 'menunggu')
                ->update([
                    'status'    => 'berlangsung',
                    'wkt_mulai' => now(),
                ]);

            DB::table('charger')
                ->where('id_charger', $sesi->id_charger)
                ->where('status', 'tersedia')
                ->update(['status' => 'digunakan']);
        });
        return redirect()->route('pengemudi.charging.index')
            ->with('success', 'Charging berhasil dimulai!');
    }
}