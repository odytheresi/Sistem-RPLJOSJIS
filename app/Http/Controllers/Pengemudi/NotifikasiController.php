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
        $userId = Auth::guard('pengemudi')->id();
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
        $userId = Auth::guard('pengemudi')->id();
        $notifikasi = Notifikasi::where('id_user', $userId)
            ->where('id_notif', $id)
            ->firstOrFail();
        $notifikasi->update([
            'status_baca' => true
        ]);
        return back()->with('success', 'Notifikasi sudah dibaca.');
    }

    // Menandai semua notifikasi sebagai sudah dibaca
    public function bacaSemua()
    {
        $userId = Auth::guard('pengemudi')->id();
        Notifikasi::where('id_user', $userId)
            ->where('status_baca', false)
            ->update([
                'status_baca' => true
            ]);
        return back()->with('success', 'Semua notifikasi sudah dibaca.');
    }
}