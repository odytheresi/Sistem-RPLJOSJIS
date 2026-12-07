<?php
namespace App\Http\Controllers\Pengemudi;
use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    // Menampilkan daftar notifikasi
    public function index()
    {
        $userId = Auth::id();
        $notifikasi = Notifikasi::where('id_user', $userId)
            ->orderByDesc('waktu')
            ->paginate(10);
        $jumlahBelumDibaca = Notifikasi::where('id_user', $userId)
            ->where('status_baca', false)
            ->count();
        return view('pengemudi.notifikasi.index', compact(
            'notifikasi',
            'jumlahBelumDibaca'
        ));
    }

    // Menandai satu notifikasi sebagai sudah dibaca
    public function baca($id)
    {
        $notifikasi = Notifikasi::where('id_user', Auth::id())
            ->where('id_notif', $id)
            ->firstOrFail();

        if (! $notifikasi->status_baca) {
            $notifikasi->update(['status_baca' => true]);
        }

        return redirect($this->tujuan($notifikasi->jenis));
    }

    private function tujuan(?string $jenis): string
    {
        return match ($jenis) {
            'keluhan'               => route('pengemudi.riwayat.index') . '#keluhan',
            'charging', 'pembayaran' => route('pengemudi.riwayat.index'),
            default                 => route('pengemudi.notifikasi.index'),
        };
    }

    // Menandai semua notifikasi sebagai sudah dibaca
    public function bacaSemua()
    {
        $userId = Auth::id();
        Notifikasi::where('id_user', $userId)
            ->where('status_baca', false)
            ->update([
                'status_baca' => true
            ]);
        return back()->with('success', 'Semua notifikasi sudah dibaca.');
    }
}