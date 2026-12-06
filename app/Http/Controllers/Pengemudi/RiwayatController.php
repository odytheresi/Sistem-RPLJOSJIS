<?php

namespace App\Http\Controllers\Pengemudi;

use App\Http\Controllers\Controller;
use App\Models\Keluhan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RiwayatController extends Controller
{
    public function index()
    {
        $userId = Auth::guard('pengemudi')->id();

        // Mengambil riwayat charging
        $riwayat = DB::table('sesi_charger as s')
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
                't.id_transaksi',
                't.mtd_bayar',
                't.status_byr'
            )
            ->orderByDesc('s.wkt_mulai')
            ->get();

        // Mengambil riwayat keluhan Pengemudi
        $keluhan = Keluhan::where('user_id', $userId)
            ->orderByDesc('waktu_kirim')
            ->get();

        return view('pengemudi.riwayat.index', compact(
            'riwayat',
            'keluhan'
        ));
    }
}