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
        $userId = Auth::id();
        $idPengemudi = DB::table('pengemudi')->where('id_user', $userId)->value('id_pengemudi');

        // Riwayat charging (leftJoin kendaraan: riwayat tetap tampil walau kendaraan sudah dihapus)
        $riwayat = DB::table('sesi_charger as s')
            ->leftJoin('kendaraan as k', 's.id_kendaraan', '=', 'k.id_kendaraan')
            ->join('charger as c', 's.id_charger', '=', 'c.id_charger')
            ->join('charging_station as st', 'c.id_station', '=', 'st.id_station')
            ->leftJoin('transaksi as t', 's.id_sesi', '=', 't.id_sesi')
            ->where('s.id_user', $userId)
            ->select(
                's.*',
                'k.no_plat',
                'k.merk',
                'k.model',
                'c.kd_charger',
                'st.nama_st',
                't.id_transaksi',
                't.status_byr',
                't.mtd_bayar'
            )
            ->orderByDesc('s.wkt_mulai')
            ->get();

        // Riwayat keluhan
        $keluhan = Keluhan::where('id_pengemudi', $idPengemudi)
            ->orderByDesc('created_at')
            ->get();

        return view('pengemudi.riwayat.index', compact(
            'riwayat',
            'keluhan'
        ));
    }
}