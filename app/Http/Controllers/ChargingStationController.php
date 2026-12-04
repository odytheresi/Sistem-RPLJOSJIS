<?php

namespace App\Http\Controllers;

use App\Models\ChargingStation;
use App\Models\Operator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ChargingStationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        $operator = $this->currentOperator();

        ChargingStation::create($validated + [
            'id_operator' => $operator->id_operator,
        ]);

        return redirect()
            ->route('operator.lokasi_stasiun')
            ->with('success', 'Charging station berhasil ditambahkan.');
    }

    public function update(Request $request, ChargingStation $station): RedirectResponse
    {
        $this->checkOwner($station);

        $station->update($request->validate($this->rules()));

        return redirect()
            ->route('operator.lokasi_stasiun')
            ->with('success', 'Charging station berhasil diperbarui.');
    }

    public function destroy(ChargingStation $station): RedirectResponse
    {
        $this->checkOwner($station);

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

    private function rules(): array
    {
        return [
            'nama_st'   => ['required', 'string', 'max:100'],
            'alamat'    => ['required', 'string'],
            'latitude'  => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'status'    => ['required', 'in:aktif,nonaktif,maintenance'],
        ];
    }

    /**
     * Operator dari sesi login manual: session('user_id') -> operator.id_user
     */
    private function currentOperator(): Operator
    {
        abort_unless(session('user_id'), 403, 'Silakan login.');

        $operator = Operator::where('id_user', session('user_id'))->first();

        abort_unless($operator, 403, 'Data operator untuk akun ini tidak ditemukan.');

        return $operator;
    }

    private function checkOwner(ChargingStation $station): void
    {
        $operator = $this->currentOperator();

        abort_unless(
            (string) $station->id_operator === (string) $operator->id_operator,
            403
        );
    }
}