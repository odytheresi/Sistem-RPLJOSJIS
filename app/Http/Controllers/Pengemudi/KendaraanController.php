<?php

namespace App\Http\Controllers\Pengemudi;

use App\Models\Kendaraan;
use App\Models\TipeKonektor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class KendaraanController extends Controller
{
    // Menampilkan daftar kendaraan
    public function index()
    {
        $pengemudi = Auth::guard('pengemudi')->user();

        $kendaraans = Kendaraan::with('tipeKonektors')
            ->where('id_user', $pengemudi->id_user)
            ->get();

        return view('kendaraan.index', compact('kendaraans'));
    }

    // Form tambah kendaraan
    public function create()
    {
        $tipeKonektors = TipeKonektor::all();

        return view('kendaraan.create', compact('tipeKonektors'));
    }

    // Menyimpan kendaraan
    public function store(Request $request)
    {
        $request->validate([
            'no_plat' => 'required|string|max:15|unique:kendaraans,no_plat',
            'merk' => 'required|string|max:50',
            'model' => 'required|string|max:50',
            'kapasitas_baterai' => 'required|numeric|min:0.01|max:999999.99',
            'tipe_konektor' => 'required|array|min:1',
            'tipe_konektor.*' => 'required|integer|distinct|exists:tipe_konektor,id_konektor',
        ]);
        $pengemudi = Auth::guard('pengemudi')->user();
        $kendaraan = Kendaraan::create([
            'id_user' => $pengemudi->id_user,
            'no_plat' => $request->no_plat,
            'merk' => $request->merk,
            'model' => $request->model,
            'kapasitas_baterai' => $request->kapasitas_baterai,
        ]);
        $kendaraan->tipeKonektors()->sync($request->tipe_konektor);
        return redirect()
            ->route('pengemudi.kendaraan.index')
            ->with('success', 'Kendaraan berhasil ditambahkan.');
    }

    // Form edit kendaraan
    public function edit($id)
    {
        $pengemudi = Auth::guard('pengemudi')->user();
        $kendaraan = Kendaraan::with('tipeKonektors')
            ->where('id_user', $pengemudi->id_user)
            ->findOrFail($id);
        $tipeKonektors = TipeKonektor::all();
        return view(
            'kendaraan.edit',
            compact('kendaraan', 'tipeKonektors')
        );
    }

    // Memperbarui kendaraan
    public function update(Request $request, $id)
    {
        $pengemudi = Auth::guard('pengemudi')->user();
        $kendaraan = Kendaraan::where('id_user', $pengemudi->id_user)
            ->findOrFail($id);
        $request->validate([
            'no_plat' => 'required|string|max:15|unique:kendaraans,no_plat,' . $kendaraan->id_kendaraan . ',id_kendaraan',
            'merk' => 'required|string|max:50',
            'model' => 'required|string|max:50',
            'kapasitas_baterai' => 'required|numeric|min:0.01|max:999999.99',
            'tipe_konektor' => 'required|array|min:1',
            'tipe_konektor.*' => 'required|integer|distinct|exists:tipe_konektor,id_konektor',
        ]);
        $kendaraan->update($request->only([
            'no_plat',
            'merk',
            'model',
            'kapasitas_baterai',
        ]));
        $kendaraan->tipeKonektors()->sync($request->tipe_konektor);
        return redirect()
            ->route('pengemudi.kendaraan.index')
            ->with('success', 'Kendaraan berhasil diperbarui.');
    }

    // Menghapus kendaraan
    public function destroy($id)
    {
        $pengemudi = Auth::guard('pengemudi')->user();
        $kendaraan = Kendaraan::where('id_user', $pengemudi->id_user)
            ->findOrFail($id);
        $kendaraan->delete();
        return redirect()
            ->route('pengemudi.kendaraan.index')
            ->with('success', 'Kendaraan berhasil dihapus.');
    }
}