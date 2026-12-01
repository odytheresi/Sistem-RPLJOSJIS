<?php
namespace App\Http\Controllers\Pengemudi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StationController extends Controller
{
     public function index()
    {
        $stations = DB::table('charging_station as s')
            ->leftJoin('charger as c', 's.id_station', '=', 'c.id_station')
            ->leftJoin('tipe_konektor as tk', 'c.id_konektor', '=', 'tk.id_konektor')
            ->select(
                's.id_station',
                's.nama_st',
                's.alamat',
                's.status as status_station',
                's.latitude',
                's.longitude',
                'c.id_charger',
                'c.kd_charger',
                'c.daya_maks',
                'c.status as status_charger',
                'tk.nm_konektor',
                'tk.jenis_charging'
            )
            ->orderBy('s.nama_st')
            ->get()
            ->groupBy('id_station');
        return view('pengemudi.station.index', compact('stations'));
    }
}
