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

        $keluhan = Keluhan::with(['station', 'perbaikan'])
            ->whereHas('station', fn ($q) => $q->where('id_operator', $op->id_operator))
            ->latest()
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

        DB::transaction(function () use ($keluhan, $validated) {
            $statusBaru = $validated['status'];
            $keluhan->update(['status' => $statusBaru]);

            $idUser = DB::table('pengemudi')
                ->where('id_pengemudi', $keluhan->id_pengemudi)
                ->value('id_user');

            if ($idUser) {
                $labelStatus = match ($statusBaru) {
                    'diproses' => 'sedang diproses oleh Operator',
                    'selesai'  => 'telah selesai diproses oleh Operator',
                    'ditolak'  => 'ditolak oleh Operator',
                    default    => 'menunggu antrean Operator',
                };

                Notifikasi::create([
                    'id_user'     => $idUser,
                    'jenis'       => 'keluhan',
                    'judul'       => 'Status Keluhan #' . $keluhan->id_keluhan,
                    'isi'         => 'Keluhan #' . $keluhan->id_keluhan . ' ' . $labelStatus . '.',
                    'status_baca' => false,
                    'waktu'       => now('Asia/Jakarta'),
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
            $keluhan->dibalas_at = now('Asia/Jakarta');
            if ($keluhan->status === 'menunggu') {
                $keluhan->status = 'diproses';
            }
            $keluhan->save();

            $idUser = DB::table('pengemudi')
                ->where('id_pengemudi', $keluhan->id_pengemudi)
                ->value('id_user');

            if ($idUser) {
                Notifikasi::create([
                    'id_user'     => $idUser,
                    'jenis'       => 'keluhan',
                    'judul'       => 'Keluhan #' . $keluhan->id_keluhan . ' (' . ucfirst($keluhan->status) . ')',
                    'isi'         => 'Operator membalas keluhan #' . $keluhan->id_keluhan . ' (status: ' . $keluhan->status . '). Buka halaman Riwayat untuk melihat balasan.',
                    'status_baca' => false,
                    'waktu'       => now('Asia/Jakarta'),
                ]);
            }
        });

        return back()->with('success', 'Balasan berhasil dikirim.');
    }

    public function destroy(Keluhan $keluhan): RedirectResponse
    {
        $this->checkOwner($keluhan, $this->currentOperator());

        if (! in_array($keluhan->status, ['selesai', 'ditolak'], true)) {
            return back()->with('error', 'Keluhan yang masih menunggu atau diproses tidak dapat dihapus. Ubah statusnya menjadi selesai atau ditolak terlebih dahulu.');
        }

        if ($keluhan->perbaikan()->whereIn('status', ['dijadwalkan', 'proses'])->exists()) {
            return back()->with('error', 'Keluhan masih memiliki maintenance yang dijadwalkan atau sedang diproses sehingga belum dapat dihapus.');
        }

        DB::transaction(function () use ($keluhan) {
            DB::table('perbaikan')
                ->where('id_keluhan', $keluhan->id_keluhan)
                ->update(['id_keluhan' => null]);

            $keluhan->delete();
        });

        return redirect()->route('operator.keluhan.index')
            ->with('success', 'Keluhan berhasil dihapus.');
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