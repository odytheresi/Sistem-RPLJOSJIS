<?php

namespace App\Http\Controllers\Pengemudi;

use App\Http\Controllers\Controller;
use App\Models\Keluhan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KeluhanController extends Controller
{
    private function idPengemudi(): int
    {
        $id = DB::table('pengemudi')->where('id_user', Auth::id())->value('id_pengemudi');

        abort_unless($id, 403, 'Data pengemudi tidak ditemukan untuk akun ini.');

        return (int) $id;
    }

    // Menampilkan halaman keluhan dan riwayat
    public function index()
    {
        $idPengemudi = $this->idPengemudi();

        $keluhan = Keluhan::where('id_pengemudi', $idPengemudi)
            ->orderByDesc('created_at')
            ->paginate(10);

        // Daftar stasiun aktif
        $stations = DB::table('charging_station')
            ->whereRaw('LOWER(status) = ?', ['aktif'])
            ->get();

        // Charger beserta konektor. Status charger tidak difilter:
        // keluhan justru sering dikirim untuk charger yang rusak atau sedang diperbaiki.
        // leftJoin konektor supaya charger tanpa tipe konektor tetap tampil.
        $chargers = DB::table('charger')
            ->join('charging_station', 'charger.id_station', '=', 'charging_station.id_station')
            ->leftJoin('tipe_konektor', 'charger.id_konektor', '=', 'tipe_konektor.id_konektor')
            ->whereRaw('LOWER(charging_station.status) = ?', ['aktif'])
            ->select(
                'charger.id_charger',
                'charger.id_station',
                'charger.kd_charger',
                'charger.daya_maks',
                'charger.status',
                'tipe_konektor.nama_konektor as nm_konektor',
                'tipe_konektor.jenis_charging'
            )
            ->orderBy('charger.kd_charger')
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
        $idPengemudi = $this->idPengemudi();

        $request->validate([
            'id_station'    => 'required|exists:charging_station,id_station',
            'id_charger'    => 'required|exists:charger,id_charger',
            'isi_pengaduan' => 'required|string',
        ], [
            'id_station.required'    => 'Lokasi stasiun harus dipilih.',
            'id_station.exists'      => 'Lokasi stasiun tidak valid.',
            'id_charger.required'    => 'Jenis charger harus dipilih.',
            'id_charger.exists'      => 'Charger tidak valid.',
            'isi_pengaduan.required' => 'Isi keluhan harus diisi.',
            'isi_pengaduan.string'   => 'Isi keluhan harus berupa teks.',
        ]);

        // Pastikan charger memang milik stasiun yang dipilih
        $chargerValid = DB::table('charger')
            ->where('id_charger', $request->id_charger)
            ->where('id_station', $request->id_station)
            ->exists();

        if (! $chargerValid) {
            return back()
                ->withInput()
                ->withErrors(['id_charger' => 'Charger tidak sesuai dengan stasiun yang dipilih.']);
        }

        Keluhan::create([
            'id_pengemudi' => $idPengemudi,
            'id_station'   => $request->id_station,
            'id_charger'   => $request->id_charger,
            'isi_keluhan'  => $request->isi_pengaduan,
            'status'       => 'menunggu',
        ]);

        return redirect()
            ->route('pengemudi.keluhan.index')
            ->with('success', 'Keluhan berhasil dikirim kepada Operator. Pantau tanggapannya di menu Riwayat.');
    }
}