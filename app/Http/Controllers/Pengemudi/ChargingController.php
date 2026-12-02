<?php
namespace App\Http\Controllers\Pengemudi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Notifikasi;

class ChargingController extends Controller
{
    // ==========================================
    // HALAMAN UTAMA CHARGING
    // ==========================================
    public function index()
    {
        $userId = Auth::guard('pengemudi')->id();
        if (!$userId) {
            return redirect()->route('pengemudi.login');
        }

        // Ambil data kendaraan milik pengemudi
        $kendaraans = DB::table('kendaraans')
            ->where('id_user', $userId)
            ->get();
        foreach ($kendaraans as $kendaraan) {
            $kendaraan->id_konektors = DB::table('kendaraan_tipe_konektor')
                ->where('id_kendaraan', $kendaraan->id_kendaraan)
                ->pluck('id_konektor');
        }

        // Ambil data charger yang aktif
        $chargers = DB::table('charger as c')
            ->join('charging_station as st', 'c.id_station', '=', 'st.id_station')
            ->join('tipe_konektor as tk', 'c.id_konektor', '=', 'tk.id_konektor')
            ->where('c.status', 'aktif')
            ->where('st.status', 'aktif')
            ->select(
                'c.id_charger',
                'c.id_station',
                'c.id_konektor',
                'c.kd_charger',
                'c.daya_maks',
                'c.status',
                'st.nama_st',
                'st.alamat',
                'tk.nm_konektor',
                'tk.jenis_charging'
            )
            ->get();
        foreach ($chargers as $charger) {
            $charger->tarif = DB::table('tarif')
                ->where('id_station', $charger->id_station)
                ->where('status', 'aktif')
                ->where('berlaku_mulai', '<=', now())
                ->orderByDesc('berlaku_mulai')
                ->first();
            $charger->sedang_digunakan = DB::table('sesi_charger')
                ->where('id_charger', $charger->id_charger)
                ->where('status', 'berlangsung')
                ->exists();
        }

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
            'id_charger' => 'required|integer',
            'energi_pakai' => 'required|numeric|min:0.01',
        ]);
        $userId = Auth::guard('pengemudi')->id();

        // Cek kendaraan milik pengemudi
        $kendaraan = DB::table('kendaraans')
            ->where('id_kendaraan', $request->id_kendaraan)
            ->where('id_user', $userId)
            ->first();
        if (!$kendaraan) {
            return back()->withErrors([
                'id_kendaraan' => 'Kendaraan tidak valid.'
            ])->withInput();
        }

        // Cek charger dan station
        $charger = DB::table('charger as c')
            ->join('charging_station as st', 'c.id_station', '=', 'st.id_station')
            ->where('c.id_charger', $request->id_charger)
            ->where('c.status', 'aktif')
            ->where('st.status', 'aktif')
            ->select('c.*', 'st.nama_st')
            ->first();
        if (!$charger) {
            return back()->withErrors([
                'id_charger' => 'Charger tidak tersedia.'
            ])->withInput();
        }

        // Cek kompatibilitas konektor
        $kompatibel = DB::table('kendaraan_tipe_konektor')
            ->where('id_kendaraan', $kendaraan->id_kendaraan)
            ->where('id_konektor', $charger->id_konektor)
            ->exists();
        if (!$kompatibel) {
            return back()->withErrors([
                'id_charger' => 'Charger tidak kompatibel dengan kendaraan.'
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

        // Ambil tarif aktif
        $tarif = DB::table('tarif')
            ->where('id_station', $charger->id_station)
            ->where('status', 'aktif')
            ->where('berlaku_mulai', '<=', now())
            ->orderByDesc('berlaku_mulai')
            ->first();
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
                        'id_charger' => $charger->id_charger,
                        'id_kendaraan' => $kendaraan->id_kendaraan,
                        'id_tarif' => $tarif->id_tarif,
                        'energi_pakai' => $energi,
                        'total_bayar' => $estimasi,
                    ]);
                DB::table('transaksi')
                    ->where('id_transaksi', $sesiLama->id_transaksi)
                    ->update([
                        'jumlah' => $estimasi,
                        'mtd_bayar' => 'Belum dipilih',
                    ]);
                return $sesiLama->id_transaksi;
            }
            $idSesi = DB::table('sesi_charger')->insertGetId([
                'id_user' => $userId,
                'id_charger' => $charger->id_charger,
                'id_kendaraan' => $kendaraan->id_kendaraan,
                'id_tarif' => $tarif->id_tarif,
                'wkt_mulai' => now(),
                'energi_pakai' => $energi,
                'durasi' => 0,
                'total_bayar' => $estimasi,
                'status' => 'menunggu',
            ]);
            return DB::table('transaksi')->insertGetId([
                'id_sesi' => $idSesi,
                'mtd_bayar' => 'Belum dipilih',
                'jumlah' => $estimasi,
                'status_byr' => 'menunggu',
                'wkt_byr' => now(),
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
        ]);
        $userId = Auth::guard('pengemudi')->id();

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

        // Ambil tarif
        $tarif = DB::table('tarif')
            ->where('id_tarif', $sesi->id_tarif)
            ->first();
        if (!$tarif) {
            return back()->withErrors([
                'charging' => 'Data tarif tidak ditemukan.'
            ]);
        }
        $energi = (float) $request->energi_terisi;
        $targetEnergi = (float) $sesi->energi_pakai;

        // Validasi energi aktual
        if ($energi > $targetEnergi) {
            return back()->withErrors([
                'charging' => 'Energi terisi tidak boleh melebihi target.'
            ]);
        }
        $waktuSelesai = now();
        $durasi = (int) Carbon::parse($sesi->wkt_mulai)
            ->diffInMinutes($waktuSelesai);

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
                    'wkt_selesai' => $waktuSelesai,
                    'energi_pakai' => $energi,
                    'durasi' => $durasi,
                    'total_bayar' => $totalBayar,
                    'status' => 'selesai',
                ]);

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
            Notifikasi::create([
                'id_user' => $userId,
                'jenis' => 'charging',
                'judul' => 'Charging Selesai',
                'isi' => $isiNotifikasi,
                'status_baca' => false,
                'waktu' => $waktuSelesai,
            ]);
        });
        return redirect()->route('pengemudi.charging.index')
            ->with('success', 'Charging berhasil diakhiri!');
    }
    public function mulaiCharging(Request $request)
    {
        $request->validate([
            'id_sesi' => 'required|integer',
        ]);
        $userId = Auth::guard('pengemudi')->id();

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

        // Pastikan charger dan station masih aktif
        $chargerAktif = DB::table('charger as c')
            ->join('charging_station as st', 'c.id_station', '=', 'st.id_station')
            ->where('c.id_charger', $sesi->id_charger)
            ->where('c.status', 'aktif')
            ->where('st.status', 'aktif')
            ->exists();
        if (!$chargerAktif) {
            return back()->withErrors([
                'charging' => 'Charger atau station sudah tidak aktif.'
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

        // Mulai sesi charging
        DB::table('sesi_charger')
            ->where('id_sesi', $sesi->id_sesi)
            ->where('status', 'menunggu')
            ->update([
                'status' => 'berlangsung',
                'wkt_mulai' => now(),
            ]);
        return redirect()->route('pengemudi.charging.index')
            ->with('success', 'Charging berhasil dimulai!');
    }
}
