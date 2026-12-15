<?php

namespace App\Http\Controllers;

use App\Models\Keluhan;
use App\Models\Notifikasi;
use App\Models\Operator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KeluhanController extends Controller
{
    public function index(): View
    {
        $op = $this->currentOperator();

        $keluhan = Keluhan::with('station')
            ->whereHas('station', fn ($q) => $q->where('id_operator', $op->id_operator))
            ->latest('waktu_kirim')
            ->get();

        return view('operator.keluhan.index', compact('keluhan'));
    }

    public function show(Keluhan $keluhan): View
    {
        $this->checkOwner($keluhan, $this->currentOperator());

        $keluhan->load(['station', 'perbaikan.charger']);

        return view('operator.keluhan.show', compact('keluhan'));
    }

    public function updateStatus(Request $request, Keluhan $keluhan): RedirectResponse
    {
        $this->checkOwner($keluhan, $this->currentOperator());
        $validated = $request->validate([
            'status' => ['required', 'in:menunggu,diproses,selesai,ditolak'],
        ]);

        $statusLama = $keluhan->status;
        $statusBaru = $validated['status'];

        DB::transaction(function () use ($keluhan, $statusLama, $statusBaru) {
            $keluhan->update([
                'status' => $statusBaru,
            ]);

            if ($statusLama !== $statusBaru) {
                Notifikasi::create([
                    'user_id' => $keluhan->user_id,
                    'jenis' => 'keluhan',
                    'judul' => 'Status Keluhan Diperbarui',
                    'isi' => 'Status keluhan #' . $keluhan->id_keluhan .
                        ' berubah menjadi ' . $statusBaru . '.',
                    'status_baca' => false,
                    'waktu' => now(),
                ]);
            }
        });

        return back()->with('success', 'Status keluhan berhasil diperbarui.');
    }

    public function balas(Request $request, Keluhan $keluhan): RedirectResponse
    {
        $this->checkOwner($keluhan, $this->currentOperator());

        $data = $request->validate([
            'balasan' => ['required', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($keluhan, $data) {
            $keluhan->balasan = $data['balasan'];
            $keluhan->dibalas_at = now();
            if ($keluhan->status === 'menunggu') {
                $keluhan->status = 'diproses';
            }
            $keluhan->save();

            // Beri tahu pengemudi lewat notifikasi yang sudah ada
            $idUser = DB::table('pengemudi')
                ->where('id_pengemudi', $keluhan->id_pengemudi)
                ->value('id_user');

            if ($idUser) {
                Notifikasi::create([
                    'id_user'     => $idUser,
                    'jenis'       => 'keluhan',
                    'judul'       => 'Keluhan Anda Dibalas',
                    'isi'         => 'Operator membalas keluhan #' . $keluhan->id_keluhan . '. Buka halaman Keluhan untuk melihat balasan.',
                    'status_baca' => false,
                    'waktu'       => now(),
                ]);
            }
        });

        return back()->with('success', 'Balasan berhasil dikirim.');
    }

    private function checkOwner(Keluhan $keluhan, Operator $op): void
    {
        $owner = optional($keluhan->station)->id_operator;

        abort_unless($owner === $op->id_operator, 403);
    }

    private function currentOperator(): Operator
    {
        $operator = Operator::where('id_user', auth()->user()->id_user)->first();

        if (! $operator) {
            throw new HttpResponseException(
                redirect('/login')->withErrors([
                    'login' => 'Silakan login sebagai operator terlebih dahulu.',
                ])
            );
        }

        return $operator;
    }
}