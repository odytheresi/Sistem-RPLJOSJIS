<?php

namespace App\Http\Controllers;

use App\Models\ChargingStation;
use App\Models\Operator;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OperatorController extends Controller
{
    /**
     * Operator milik user yang sedang login.
     * Skema: user.id_user -> operator.id_user
     * Mendukung sesi Auth::login dan login manual (session id_user / user_id).
     */
    private function operatorLogin(): Operator
    {
        $userId = auth()->check()
            ? auth()->user()->id_user
            : (session('id_user') ?? session('user_id'));

        abort_unless($userId, 403, 'Silakan login.');

        $op = Operator::where('id_user', $userId)->first();

        abort_unless($op, 403, 'Akun ini belum terdaftar sebagai operator.');

        return $op;
    }

    public function index(): View
    {
        $op = $this->operatorLogin();

        // Tabel user hanya punya kolom `identifier` (tidak ada email), jadi identifier
        // inilah yang ditampilkan sebagai akun login operator.
        $identifier = DB::table('user')
            ->where('id_user', $op->id_user)
            ->value('identifier');

        $operator = [
            'id_operator' => $op->id_operator,
            'nama'        => $op->nama_operator ?: 'Operator',
            'no_hp'       => $op->no_hp,
            'email'       => $identifier,
            'created_at'  => $op->created_at ? $op->created_at->toIso8601String() : null,
        ];

        // ===== Stasiun (semua operator berbagi data) =====
        $stationRows = DB::table('charging_station')
            ->orderBy('id_station')
            ->get();

        $stationIds = $stationRows->pluck('id_station');

        $chargingStations = $stationRows->map(fn ($s) => [
            'id'         => $s->id_station,
            'id_station' => $s->id_station,
            'nama_st'    => $s->nama_st,
            'alamat'     => $s->alamat,
            'status'     => $s->status,
        ])->values();

        // ===== Charger =====
        $chargers = DB::table('charger')
            ->join('charging_station', 'charger.id_station', '=', 'charging_station.id_station')
            ->leftJoin('tipe_konektor', 'charger.id_konektor', '=', 'tipe_konektor.id_konektor')
            ->whereIn('charger.id_station', $stationIds)
            ->select(
                'charger.id_charger',
                'charger.kd_charger',
                'charger.daya_maks',
                'charger.status',
                'charging_station.nama_st',
                'tipe_konektor.nama_konektor as nm_konektor'
            )
            ->orderBy('charger.id_charger')
            ->get()
            ->map(fn ($c) => [
                'id_charger'       => $c->id_charger,
                'kd_charger'       => $c->kd_charger,
                'daya_maks'        => $c->daya_maks,
                'status'           => $c->status,
                'charging_station' => ['nama_st' => $c->nama_st],
                'tipe_konektor'    => ['nm_konektor' => $c->nm_konektor],
            ])->values();

        // ===== Tarif =====
        $tarifs = DB::table('tarifs')
            ->join('charger', 'tarifs.id_charger', '=', 'charger.id_charger')
            ->join('charging_station', 'charger.id_station', '=', 'charging_station.id_station')
            ->whereIn('charger.id_station', $stationIds)
            ->select(
                'tarifs.id',
                'tarifs.harga_per_kWh',
                'tarifs.berlaku_mulai',
                'charger.kd_charger',
                'charging_station.nama_st'
            )
            ->orderBy('tarifs.id')
            ->get()
            ->map(fn ($t) => [
                'id'            => $t->id,
                'harga_per_kWh' => $t->harga_per_kWh,
                'berlaku_mulai' => $t->berlaku_mulai,
                'charger'       => [
                    'kd_charger'       => $t->kd_charger,
                    'charging_station' => ['nama_st' => $t->nama_st],
                ],
            ])->values();

        // ===== Keluhan =====
        $keluhan = DB::table('keluhan')
            ->leftJoin('charging_station', 'keluhan.id_station', '=', 'charging_station.id_station')
            ->leftJoin('pengemudi', 'keluhan.id_pengemudi', '=', 'pengemudi.id_pengemudi')
            ->leftJoin('user', 'pengemudi.id_user', '=', 'user.id_user')
            ->whereIn('keluhan.id_station', $stationIds)
            ->select(
                'keluhan.created_at',
                'keluhan.isi_keluhan',
                'keluhan.status',
                'charging_station.nama_st',
                'user.identifier as nma_user'
            )
            ->orderByDesc('keluhan.created_at')
            ->limit(10)
            ->get()
            ->map(fn ($k) => [
                'tanggal'   => $k->created_at ? Carbon::parse($k->created_at)->format('d/m/Y') : '-',
                'stasiun'   => $k->nama_st ?? '-',
                'pengemudi' => $k->nma_user ?? '-',
                'keluhan'   => $k->isi_keluhan ?? '-',
                'status'    => $k->status,
            ])->values();

        // ===== Angka statistik =====
        $perStatus = DB::table('charger')
            ->whereIn('id_station', $stationIds)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalStation       = $stationIds->count();
        $totalCharger       = (int) $perStatus->sum();
        $chargerAktif       = (int) ($perStatus['tersedia'] ?? 0) + (int) ($perStatus['digunakan'] ?? 0);
        $chargerNonaktif    = (int) ($perStatus['error'] ?? 0);
        $chargerMaintenance = (int) ($perStatus['perbaikan'] ?? 0);

        return view('operator.dashboard', compact(
            'operator',
            'chargingStations',
            'chargers',
            'tarifs',
            'keluhan',
            'totalStation',
            'totalCharger',
            'chargerAktif',
            'chargerNonaktif',
            'chargerMaintenance'
        ));
    }

       public function lokasiStasiun(): View
     {
        $op = $this->operatorLogin();

        // Hanya stasiun milik operator yang login (konsisten dengan checkOwner
        // di ChargingStationController untuk edit/hapus)
        $chargingStations = ChargingStation::where('id_operator', $op->id_operator)
            ->with(['chargers.konektor', 'chargers.tarifs', 'chargers.perbaikan'])
            ->orderBy('id_station')
            ->get();

        // Stasiun yang baru ditambah/diedit dinaikkan ke posisi paling atas
        $sorot = session('sorot');
        if ($sorot) {
            $chargingStations = $chargingStations
                ->sortBy(fn ($s) => (string) $s->getKey() === (string) $sorot ? 0 : 1)
                ->values();
        }

        return view('operator.lokasi_stasiun', compact('chargingStations'));
    }
}