<?php

namespace App\Http\Controllers\Pengemudi;

use App\Http\Controllers\Controller;
use App\Models\Keluhan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KeluhanController extends Controller
{
    // Menampilkan halaman keluhan dan riwayat
    public function index()
    {
        $userId = Auth::guard('pengemudi')->id();

        $keluhan = Keluhan::where('user_id', $userId)
            ->orderBy('waktu_kirim', 'desc')
            ->paginate(10);

        // Mengambil daftar stasiun
        $stations = DB::table('charging_station')
            ->where('status', 'aktif')
            ->get();

        // Mengambil charger beserta jenis konektor dan nama stasiun
        $chargers = DB::table('charger')
            ->join('charging_station', 'charger.id_station', '=', 'charging_station.id_station')
            ->join('tipe_konektor', 'charger.id_konektor', '=', 'tipe_konektor.id_konektor')
            ->where('charger.status', 'aktif')
            ->where('charging_station.status', 'aktif')
            ->select(
                'charger.id_charger',
                'charger.id_station',
                'charger.kd_charger',
                'charger.daya_maks',
                'tipe_konektor.nm_konektor',
                'tipe_konektor.jenis_charging'
            )
            ->get();

        return view('pengemudi.keluhan.index', compact(
            'keluhan',
            'stations',
            'chargers'
        ));
    }

    // Menyimpan keluhan baru
    public function store(Request $request)
    {
        $request->validate([
            'id_station' => 'required|exists:charging_station,id_station',
            'id_charger' => 'required|exists:charger,id_charger',
            'isi_pengaduan' => 'required|string',
        ], [
            'id_station.required' => 'Lokasi stasiun harus dipilih.',
            'id_charger.required' => 'Jenis charger harus dipilih.',
            'isi_pengaduan.required' => 'Isi keluhan harus diisi.',
        ]);

        // Memastikan charger sesuai dengan stasiun yang dipilih
        $chargerValid = DB::table('charger')
            ->where('id_charger', $request->id_charger)
            ->where('id_station', $request->id_station)
            ->where('status', 'aktif')
            ->exists();

        if (!$chargerValid) {
            return back()
                ->withInput()
                ->withErrors(['id_charger' => 'Charger tidak sesuai dengan stasiun yang dipilih.']);
        }

        Keluhan::create([
            'user_id' => Auth::guard('pengemudi')->id(),
            'id_station' => $request->id_station,
            'id_charger' => $request->id_charger,
            'jenis' => 'keluhan',
            'subjek' => 'Keluhan Stasiun',
            'isi_pengaduan' => $request->isi_pengaduan,
            'status' => 'menunggu',
            'waktu_kirim' => now(),
        ]);

        return redirect()
            ->route('pengemudi.keluhan.index')
            ->with('success', 'Keluhan berhasil dikirim kepada Operator.');
    }
}