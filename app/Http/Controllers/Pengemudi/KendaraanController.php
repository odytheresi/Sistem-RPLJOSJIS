<?php

namespace App\Http\Controllers\Pengemudi;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Models\Pengemudi;
use App\Models\TipeKonektor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class KendaraanController extends Controller
{
    private function pengemudiLogin(): Pengemudi
    {
        $pengemudi = Auth::user()?->pengemudi;

        abort_unless($pengemudi, 403, 'Data pengemudi tidak ditemukan untuk akun ini.');

        return $pengemudi;
    }

        private function aturan(?int $abaikanId = null): array
    {
        $unikPlat = 'unique:kendaraan,no_plat' . ($abaikanId ? ',' . $abaikanId . ',id_kendaraan' : '');

        $bateraiMin   = config('ev.baterai_min', 1);
        $bateraiMaks  = config('ev.baterai_maks', 250);
        $konektorMaks = config('ev.konektor_maks', 2);

        return [
            'no_plat'           => 'required|string|max:15|' . $unikPlat,
            'merk'              => 'required|string|max:50',
            'model'             => 'required|string|max:50',
            'tahun'             => 'nullable|integer|between:1901,2155',
            'kapasitas_baterai' => "required|numeric|min:{$bateraiMin}|max:{$bateraiMaks}",
            'tipe_konektor'     => "required|array|min:1|max:{$konektorMaks}",
            'tipe_konektor.*'   => ['distinct', Rule::exists(TipeKonektor::class, 'id_konektor')],
        ];
    }

    private function pesan(): array
    {
        $bateraiMin   = config('ev.baterai_min', 1);
        $bateraiMaks  = config('ev.baterai_maks', 250);
        $konektorMaks = config('ev.konektor_maks', 2);

        return [
            'kapasitas_baterai.required' => 'Kapasitas baterai wajib diisi.',
            'kapasitas_baterai.numeric'  => 'Kapasitas baterai harus berupa angka.',
            'kapasitas_baterai.min'      => "Kapasitas baterai minimal {$bateraiMin} kWh.",
            'kapasitas_baterai.max'      => "Kapasitas baterai maksimal {$bateraiMaks} kWh.",
            'tipe_konektor.required'     => 'Pilih minimal 1 tipe konektor.',
            'tipe_konektor.min'          => 'Pilih minimal 1 tipe konektor.',
            'tipe_konektor.max'          => "Tipe konektor maksimal {$konektorMaks} pilihan.",
            'tipe_konektor.*.distinct'   => 'Tipe konektor tidak boleh dipilih dua kali.',
            'tipe_konektor.*.exists'     => 'Tipe konektor yang dipilih tidak valid.',
        ];
    }

    // Menampilkan daftar kendaraan
    public function index()
    {
        $pengemudi = $this->pengemudiLogin();

        $kendaraans = Kendaraan::with('tipeKonektors')
            ->withCount('sesiCharger')
            ->where('id_pengemudi', $pengemudi->id_pengemudi)
            ->get();

        return view('kendaraan.index', compact('kendaraans'));
    }

    // Form tambah kendaraan
    public function create()
    {
        $tipeKonektors = TipeKonektor::all();

        return view('kendaraan.create', compact('tipeKonektors'));
    }

    // Menyimpan kendaraan baru
    public function store(Request $request)
    {
        $pengemudi = $this->pengemudiLogin();

        $data = $request->validate($this->aturan(), $this->pesan());

        // Kalau salah satu gagal, semuanya dibatalkan
        DB::transaction(function () use ($pengemudi, $data) {
            $kendaraan = Kendaraan::create([
                'id_pengemudi'      => $pengemudi->id_pengemudi,
                'no_plat'           => $data['no_plat'],
                'merk'              => $data['merk'],
                'model'             => $data['model'],
                'tahun'             => $data['tahun'] ?? null,
                'kapasitas_baterai' => $data['kapasitas_baterai'],
            ]);

            $kendaraan->tipeKonektors()->sync($data['tipe_konektor']);
        });

        return redirect()
            ->route('pengemudi.kendaraan.index')
            ->with('success', 'Kendaraan berhasil ditambahkan.');
    }

    // Form edit kendaraan
    public function edit($id)
    {
        $pengemudi = $this->pengemudiLogin();

        $kendaraan = Kendaraan::with('tipeKonektors')
            ->where('id_pengemudi', $pengemudi->id_pengemudi)
            ->findOrFail($id);
        $tipeKonektors = TipeKonektor::all();

        return view('kendaraan.edit', compact('kendaraan', 'tipeKonektors'));
    }

    // Memperbarui kendaraan
    public function update(Request $request, $id)
    {
        $pengemudi = $this->pengemudiLogin();

        $kendaraan = Kendaraan::where('id_pengemudi', $pengemudi->id_pengemudi)
            ->findOrFail($id);

                $data = $request->validate($this->aturan($kendaraan->id_kendaraan), $this->pesan());

        DB::transaction(function () use ($kendaraan, $data) {
            $kendaraan->update([
                'no_plat'           => $data['no_plat'],
                'merk'              => $data['merk'],
                'model'             => $data['model'],
                'tahun'             => $data['tahun'] ?? $kendaraan->tahun,
                'kapasitas_baterai' => $data['kapasitas_baterai'],
            ]);

            $kendaraan->tipeKonektors()->sync($data['tipe_konektor']);
        });

        return redirect()
            ->route('pengemudi.kendaraan.index')
            ->with('success', 'Kendaraan berhasil diperbarui.');
    }

    // Menghapus kendaraan
        public function destroy($id)
    {
        $pengemudi = $this->pengemudiLogin();

        $kendaraan = Kendaraan::where('id_pengemudi', $pengemudi->id_pengemudi)
            ->findOrFail($id);

        // Kendaraan yang punya riwayat sesi charging tidak boleh dihapus
        if ($kendaraan->sesiCharger()->exists()) {
            return redirect()
                ->route('pengemudi.kendaraan.index')
                ->withErrors([
                    'hapus' => 'Kendaraan ' . $kendaraan->no_plat . ' tidak dapat dihapus karena sudah memiliki riwayat sesi charging.',
                ]);
        }

        try {
            DB::transaction(function () use ($kendaraan) {
                $kendaraan->tipeKonektors()->detach();
                $kendaraan->delete();
            });
        } catch (QueryException $e) {
            return redirect()
                ->route('pengemudi.kendaraan.index')
                ->withErrors([
                    'hapus' => 'Kendaraan tidak dapat dihapus karena masih terhubung dengan data lain.',
                ]);
        }

        return redirect()
            ->route('pengemudi.kendaraan.index')
            ->with('success', 'Kendaraan berhasil dihapus.');
    }
}