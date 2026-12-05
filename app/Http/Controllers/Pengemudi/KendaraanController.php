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

        return [
            'no_plat'           => 'required|string|max:15|' . $unikPlat,
            'merk'              => 'required|string|max:50',
            'model'             => 'required|string|max:50',
            'tahun'             => 'nullable|integer|between:1901,2155',
            'kapasitas_baterai' => 'required|numeric|min:0.01|max:999999.99',
            'tipe_konektor'     => 'nullable|array',
            'tipe_konektor.*'   => [Rule::exists(TipeKonektor::class, 'id_konektor')],
        ];
    }

    // Menampilkan daftar kendaraan
    public function index()
    {
        $pengemudi = $this->pengemudiLogin();

        $kendaraans = Kendaraan::with('tipeKonektors')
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

    // Menyimpan kendaraan beserta tipe konektornya
    public function store(Request $request)
    {
        $pengemudi = $this->pengemudiLogin();

        $data = $request->validate($this->aturan());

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

            $kendaraan->tipeKonektors()->sync($data['tipe_konektor'] ?? []);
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

        $data = $request->validate($this->aturan($kendaraan->id_kendaraan));

        DB::transaction(function () use ($request, $kendaraan, $data) {
            $kendaraan->update([
                'no_plat'           => $data['no_plat'],
                'merk'              => $data['merk'],
                'model'             => $data['model'],
                'tahun'             => $data['tahun'] ?? $kendaraan->tahun,
                'kapasitas_baterai' => $data['kapasitas_baterai'],
            ]);

            // Konektor hanya diubah kalau form edit mengirim pilihannya
            if ($request->has('tipe_konektor')) {
                $kendaraan->tipeKonektors()->sync($data['tipe_konektor'] ?? []);
            }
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

        DB::transaction(function () use ($kendaraan) {
            $kendaraan->tipeKonektors()->detach();
            $kendaraan->delete();
        });

        return redirect()
            ->route('pengemudi.kendaraan.index')
            ->with('success', 'Kendaraan berhasil dihapus.');
    }
}