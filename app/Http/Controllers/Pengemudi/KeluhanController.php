<?php

namespace App\Http\Controllers\Pengemudi;

use App\Http\Controllers\Controller;
use App\Models\Keluhan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KeluhanController extends Controller
{
    // Mengambil ID Pengemudi dari akun yang sedang login
    private function idPengemudi(): int
    {
        $id = Auth::id();

        abort_unless(
            $id && DB::table('pengemudi')->where('user_id', $id)->exists(),
            403,
            'Data pengemudi tidak ditemukan.'
        );

        return (int) $id;
    }

    // Menampilkan halaman keluhan
    public function index()
    {
        $userId = $this->idPengemudi();

        // Riwayat keluhan milik Pengemudi yang login
        $keluhan = DB::table('keluhan')
            ->where('user_id', $userId)
            ->orderByDesc('waktu_kirim')
            ->paginate(10);

        // Daftar stasiun aktif
        $stations = DB::table('charging_station')
            ->whereRaw('LOWER(status) = ?', ['aktif'])
            ->get();

        // Charger beserta konektor.
        // Status charger tidak difilter karena keluhan bisa ditujukan
        // untuk charger yang rusak atau sedang diperbaiki.
        $chargers = DB::table('charger')
            ->join(
                'charging_station',
                'charger.id_station',
                '=',
                'charging_station.id_station'
            )
            ->leftJoin(
                'tipe_konektor',
                'charger.id_konektor',
                '=',
                'tipe_konektor.id_konektor'
            )
            ->whereRaw('LOWER(charging_station.status) = ?', ['aktif'])
            ->select(
                'charger.id_charger',
                'charger.id_station',
                'charger.kd_charger',
                'charger.daya_maks',
                'charger.status',
                'tipe_konektor.nm_konektor as nama_konektor',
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
        $userId = $this->idPengemudi();

        $validated = $request->validate([
            'id_station' => 'required|exists:charging_station,id_station',
            'id_charger' => 'required|exists:charger,id_charger',
            'isi_pengaduan' => 'required|string',
        ], [
            'id_station.required' => 'Lokasi stasiun harus dipilih.',
            'id_station.exists' => 'Lokasi stasiun tidak valid.',
            'id_charger.required' => 'Jenis charger harus dipilih.',
            'id_charger.exists' => 'Charger tidak valid.',
            'isi_pengaduan.required' => 'Isi keluhan harus diisi.',
            'isi_pengaduan.string' => 'Isi keluhan harus berupa teks.',
        ]);

        // Memastikan charger sesuai dengan stasiun pilihan
        $chargerValid = DB::table('charger')
            ->where('id_charger', $validated['id_charger'])
            ->where('id_station', $validated['id_station'])
            ->exists();

        if (! $chargerValid) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_charger' => 'Charger tidak sesuai dengan stasiun yang dipilih.'
                ]);
        }

        // Menyimpan keluhan sesuai struktur tabel database
        DB::table('keluhan')->insert([
            'user_id' => $userId,
            'id_station' => $validated['id_station'],
            'id_charger' => $validated['id_charger'],
            'subjek' => 'Keluhan Stasiun',
            'isi_pengaduan' => $validated['isi_pengaduan'],
            'status' => 'menunggu',
        ]);

        return redirect()
            ->route('pengemudi.keluhan.index')
            ->with('success', 'Keluhan berhasil dikirim kepada Operator. Pantau tanggapannya di menu Riwayat.');
    }
}