<?php

namespace App\Http\Controllers;

use App\Models\Charger;
use App\Models\Operator;
use App\Models\Tarif;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TarifController extends Controller
{
    private function currentOperator(): Operator
    {
        $op = auth()->user()->id_user
            ? Operator::where('id_user', auth()->user()->id_user)->first()
            : null;

        if (! $op) {
            throw new HttpResponseException(redirect('/login'));
        }

        return $op;
    }

    private function ownedChargers(Operator $op)
    {
        return Charger::with('station')
            ->whereHas('station', fn ($q) => $q->where('id_operator', $op->id_operator));
    }

    private function rules(): array
    {
        return [
            'id_charger' => ['required', 'integer'],
            'harga_per_kWh' => ['required', 'numeric', 'min:0', 'max:'.config('ev.max_harga_per_kwh')],
            'berlaku_mulai' => ['required', 'date'],
        ];
    }

    private function messages(): array
    {
        return [
            'harga_per_kWh.max' => 'Harga per kWh maksimal Rp '.number_format((float) config('ev.max_harga_per_kwh'), 0, ',', '.').'.',
        ];
    }

    public function index(): View
    {
        $op = $this->currentOperator();

        $tarifs = Tarif::with('charger.station')
            ->whereHas('charger.station', fn ($q) => $q->where('id_operator', $op->id_operator))
            ->orderByDesc('berlaku_mulai')
            ->get();

        return view('operator.tarif.index', compact('tarifs'));
    }

    public function create(): View
    {
        $chargers = $this->ownedChargers($this->currentOperator())->get();

        return view('operator.tarif.create', compact('chargers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $op = $this->currentOperator();
        $data = $request->validate($this->rules(), $this->messages());

        $charger = $this->ownedChargers($op)->where('id_charger', $data['id_charger'])->firstOrFail();

        Tarif::create([
            'id_charger' => $charger->id_charger,
            'harga_per_kWh' => $data['harga_per_kWh'],
            'berlaku_mulai' => $data['berlaku_mulai'],
        ]);

        return redirect()->route('operator.tarif.index')->with('success', 'Tarif berhasil ditambahkan.');
    }

    public function edit(Tarif $tarif): View
    {
        $op = $this->currentOperator();
        $this->checkOwner($tarif, $op);

        $chargers = $this->ownedChargers($op)->get();

        return view('operator.tarif.edit', compact('tarif', 'chargers'));
    }

    public function update(Request $request, Tarif $tarif): RedirectResponse
    {
        $op = $this->currentOperator();
        $this->checkOwner($tarif, $op);

        $data = $request->validate($this->rules(), $this->messages());

        $charger = $this->ownedChargers($op)->where('id_charger', $data['id_charger'])->firstOrFail();

        $payload = [
            'id_charger' => $charger->id_charger,
            'harga_per_kWh' => $data['harga_per_kWh'],
            'berlaku_mulai' => $data['berlaku_mulai'],
        ];

        // Kalau tarif ini sudah dipakai sesi, jangan diubah. Buat tarif baru.
        if (DB::table('sesi_charger')->where('id_tarif', $tarif->id)->exists()) {
            Tarif::create($payload);

            return redirect()->route('operator.tarif.index')
                ->with('success', 'Tarif baru dibuat. Sesi yang sudah ada tetap memakai tarif lama.');
        }

        $tarif->update($payload);

        return redirect()->route('operator.tarif.index')->with('success', 'Tarif berhasil diperbarui.');
    }

    public function destroy(Tarif $tarif): RedirectResponse
    {
        $this->checkOwner($tarif, $this->currentOperator());

        if (DB::table('sesi_charger')->where('id_tarif', $tarif->id)->exists()) {
            return back()->withErrors(['tarif' => 'Tarif ini sudah dipakai sesi charging dan tidak bisa dihapus.']);
        }

        $tarif->delete();

        return redirect()->route('operator.tarif.index')->with('success', 'Tarif berhasil dihapus.');
    }
}
