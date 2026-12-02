<?php
namespace App\Http\Controllers\Pengemudi;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class LokasiController extends Controller
{
    public function index()
    {
        $stations = DB::table('charging_station as st')
            ->leftJoin('charger as c', 'st.id_station', '=', 'c.id_station')
            ->select(
                'st.id_station',
                'st.nama_st',
                'st.alamat',
                'st.latitude',
                'st.longitude',
                'st.status'
            )
            ->selectRaw('COUNT(c.id_charger) as total_charger')
            ->selectRaw("
                SUM(CASE WHEN c.status = 'aktif' THEN 1 ELSE 0 END)
                as charger_aktif
            ")
            ->selectRaw("
                COALESCE(
                    SUM(CASE WHEN c.status = 'aktif' THEN c.daya_maks ELSE 0 END),
                    0
                ) as total_daya
            ")
            ->groupBy(
                'st.id_station',
                'st.nama_st',
                'st.alamat',
                'st.latitude',
                'st.longitude',
                'st.status'
            )
            ->get();

        return view('pengemudi.location.index', compact('stations'));
    }
}