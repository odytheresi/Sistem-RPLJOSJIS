<?php

namespace App\Http\Controllers;

use App\Models\ChargingStation;
use App\Models\Operator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChargingStationController extends Controller
{
    /**
     * Daftar stasiun milik operator yang sedang login.
     */
    public function index(): View
    {
        $operator = $this->currentOperator();

        $stations = ChargingStation::withCount('chargers')
            ->where('id_operator', $operator->id_operator)
            ->latest()
            ->get();

        return view('operator.station.index', compact('stations'));
    }

    public function create(): View
    {
        return view('operator.station.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules(), $this->messages());

        $operator = $this->currentOperator();

        // id_operator dicatat sebagai pembuat stasiun
        $station = ChargingStation::create($validated + [
            'id_operator' => $operator->id_operator,
        ]);

        return redirect()
            ->route('operator.lokasi_stasiun')
            ->with('success', 'Charging station berhasil ditambahkan.')
            ->with('sorot', $station->getKey());
    }

    public function show(ChargingStation $station): View
    {
        $station->load([
            'chargers.konektor',
            'tarifs',
            'keluhan',
        ]);

        return view('operator.station.show', compact('station'));
    }

    public function edit(ChargingStation $station): View
    {
        return view('operator.station.edit', compact('station'));
    }

    public function update(Request $request, ChargingStation $station): RedirectResponse
    {
        $station->update($request->validate($this->rules(), $this->messages()));

        return redirect()
            ->route('operator.lokasi_stasiun')
            ->with('success', 'Charging station berhasil diperbarui.')
            ->with('sorot', $station->getKey());
    }

    public function destroy(ChargingStation $station): RedirectResponse
    {
        if ($station->chargers()->exists()) {
            return redirect()
                ->route('operator.lokasi_stasiun')
                ->with('error', 'Stasiun tidak dapat dihapus karena masih memiliki charger terdaftar.');
        }

        $station->delete();

        return redirect()
            ->route('operator.lokasi_stasiun')
            ->with('success', 'Charging station berhasil dihapus.');
    }

    /**
     * Khusus pengemudi: hanya melihat titik lokasi (read-only).
     */
    public function lokasi(): View
    {
        $stations = ChargingStation::query()
            ->withCount([
                'chargers as total_charger',
                'chargers as charger_aktif' => fn ($q) => $q->where('status', 'tersedia'),
            ])
            ->withSum(
                ['chargers as total_daya' => fn ($q) => $q->where('status', 'tersedia')],
                'daya_maks'
            )
            ->get();

        // Kalau tidak ada charger tersedia, daya = 0
        foreach ($stations as $station) {
            $station->total_daya = $station->total_daya ?? 0;
        }

        return view('pengemudi.location.index', compact('stations'));
    }

    private function rules(): array
    {
        return [
            'nama_st'   => ['required', 'string', 'max:100'],
            'alamat'    => ['required', 'string'],
            // Batas wilayah Indonesia
            'latitude'  => ['required', 'numeric', 'between:-11,6'],
            'longitude' => ['required', 'numeric', 'between:95,141'],
            'status'    => ['required', 'in:aktif,nonaktif,maintenance'],
        ];
    }

    private function messages(): array
    {
        return [
            'nama_st.required'   => 'Nama stasiun wajib diisi.',
            'nama_st.max'        => 'Nama stasiun maksimal 100 karakter.',
            'alamat.required'    => 'Alamat wajib diisi.',
            'latitude.required'  => 'Latitude wajib diisi.',
            'latitude.numeric'   => 'Latitude harus berupa angka.',
            'latitude.between'   => 'Latitude harus di wilayah Indonesia, yaitu antara -11 dan 6.',
            'longitude.required' => 'Longitude wajib diisi.',
            'longitude.numeric'  => 'Longitude harus berupa angka.',
            'longitude.between'  => 'Longitude harus di wilayah Indonesia, yaitu antara 95 dan 141.',
            'status.required'    => 'Status wajib dipilih.',
            'status.in'          => 'Status tidak valid.',
        ];
    }

    /**
     * Operator dari akun yang login.
     * Skema: user.id_user -> operator.id_user
     * Mendukung Auth::login dan login manual (session id_user / user_id).
     */
    private function currentOperator(): Operator
    {
        $userId = auth()->check()
            ? auth()->user()->id_user
            : (session('id_user') ?? session('user_id'));

        abort_unless($userId, 403, 'Silakan login.');

        $operator = Operator::where('id_user', $userId)->first();

        abort_unless($operator, 403, 'Data operator untuk akun ini tidak ditemukan.');

        return $operator;
    }
}