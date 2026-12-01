<?php

namespace App\Http\Controllers\Pengemudi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Notifikasi;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::guard('pengemudi')->id();
        $idTransaksi = $request->query('id');
        if (!$idTransaksi) {
            return redirect()->route('pengemudi.charging.index')
                ->with('error', 'Transaksi pembayaran tidak ditemukan.');
        }
        $transaksi = DB::table('transaksi as t')
            ->join('sesi_charger as s', 't.id_sesi', '=', 's.id_sesi')
            ->where('t.id_transaksi', $idTransaksi)
            ->where('s.user_id', $userId)
            ->where('t.status_byr', 'menunggu')
            ->select('t.*', 's.energi_pakai', 's.durasi')
            ->first();
        if (!$transaksi) {
            return redirect()->route('pengemudi.charging.index')
                ->with('error', 'Transaksi tidak ditemukan atau sudah dibayar.');
        }
        return view('pengemudi.pembayaran.index', compact('transaksi'));
    }
    public function bayar(Request $request, $id)
    {
        $request->validate([
            'mtd_bayar' => 'required|in:Transfer Bank,DANA,OVO,GoPay,Tunai,QRIS',
        ]);
        $userId = Auth::guard('pengemudi')->id();
        $transaksi = DB::table('transaksi as t')
            ->join('sesi_charger as s', 't.id_sesi', '=', 's.id_sesi')
            ->where('t.id_transaksi', $id)
            ->where('s.user_id', $userId)
            ->where('t.status_byr', 'menunggu')
            ->select('t.id_transaksi','t.jumlah')
            ->first();
        if (!$transaksi) {
            return back()->withErrors([
                'pembayaran' => 'Transaksi tidak ditemukan atau sudah dibayar.'
            ]);
        }

        // Jika memilih QRIS, tampilkan halaman QR terlebih dahulu
        if ($request->mtd_bayar === 'QRIS') {
            return redirect()->route('pengemudi.pembayaran.qr', [
                'id' => $id
            ]);
        }

        // Pembayaran metode lain tetap seperti sebelumnya
        $waktuBayar = now();
        DB::transaction(function () use (
            $id,
            $request,
            $userId,
            $transaksi,
            $waktuBayar
        ) {
            DB::table('transaksi')
                ->where('id_transaksi', $id)
                ->where('status_byr', 'menunggu')
                ->update([
                    'mtd_bayar' => $request->mtd_bayar,
                    'status_byr' => 'berhasil',
                    'wkt_byr' => $waktuBayar,
                ]);

            Notifikasi::create([
                'user_id' => $userId,
                'jenis' => 'pembayaran',
                'judul' => 'Pembayaran Berhasil',
                'isi' => 'Pembayaran menggunakan '
                    . $request->mtd_bayar
                    . ' berhasil dilakukan. Total pembayaran: Rp '
                    . number_format((float) $transaksi->jumlah, 0, ',', '.')
                    . '. Terima kasih telah menggunakan layanan EV Charging.',
                'status_baca' => false,
                'waktu' => $waktuBayar,
            ]);
        });
        return redirect()->route(
            'pengemudi.pembayaran.bukti',
            ['id' => $id]
        );
    }
    // Menampilkan kamera scanner QRIS
    public function qr($id)
    {
        $userId = Auth::guard('pengemudi')->id();
        $transaksi = DB::table('transaksi as t')
            ->join('sesi_charger as s', 't.id_sesi', '=', 's.id_sesi')
            ->where('t.id_transaksi', $id)
            ->where('s.user_id', $userId)
            ->where('t.status_byr', 'menunggu')
            ->select('t.*')
            ->first();
        if (!$transaksi) {
            return redirect()->route('pengemudi.pembayaran.index')
                ->withErrors([
                    'pembayaran' => 'Transaksi tidak ditemukan atau sudah dibayar.'
                ]);
        }
        return view('pengemudi.pembayaran.scan', compact('transaksi'));
    }

    // Konfirmasi pembayaran QRIS simulasi
    public function konfirmasiQr(Request $request, $id)
    {
        $request->validate([
            'scanned_qr' => 'required|string|max:500',
        ]);
        $userId = Auth::guard('pengemudi')->id();
        $transaksi = DB::table('transaksi as t')
            ->join('sesi_charger as s', 't.id_sesi', '=', 's.id_sesi')
            ->where('t.id_transaksi', $id)
            ->where('s.user_id', $userId)
            ->where('t.status_byr', 'menunggu')
            ->select('t.*')
            ->first();
        if (!$transaksi) {
            return redirect()->route('pengemudi.pembayaran.index')
                ->withErrors([
                    'pembayaran' => 'Transaksi tidak ditemukan atau sudah diproses.'
                ]);
        }

        // Format QRIS simulasi yang harus dibaca scanner
        $qrYangBenar = 'EVCHARGING|TRX=' . $transaksi->id_transaksi
            . '|AMOUNT=' . number_format((float) $transaksi->jumlah, 2, '.', '');
        if (!hash_equals($qrYangBenar, $request->scanned_qr)) {
            return back()->withErrors([
                'pembayaran' => 'QR Code tidak sesuai dengan transaksi atau nominal tagihan.'
            ]);
        }
        $waktuBayar = now();
        DB::transaction(function () use (
            $id,
            $userId,
            $transaksi,
            $waktuBayar
        ) {
            DB::table('transaksi')
                ->where('id_transaksi', $id)
                ->where('status_byr', 'menunggu')
                ->update([
                    'mtd_bayar' => 'QRIS',
                    'status_byr' => 'berhasil',
                    'wkt_byr' => $waktuBayar,
                ]);
            Notifikasi::create([
                'user_id' => $userId,
                'jenis' => 'pembayaran',
                'judul' => 'Pembayaran QRIS Berhasil',
                'isi' => 'Pembayaran melalui QRIS berhasil dilakukan. Total pembayaran: Rp '
                    . number_format((float) $transaksi->jumlah, 0, ',', '.')
                    . '. Terima kasih telah menggunakan layanan EV Charging.',
                'status_baca' => false,
                'waktu' => $waktuBayar,
            ]);
        });
        return redirect()->route('pengemudi.pembayaran.bukti', [
            'id' => $id
        ]);
    }
    public function bukti($id)
    {
        $userId = Auth::guard('pengemudi')->id();
        $transaksi = DB::table('transaksi as t')
            ->join('sesi_charger as s', 't.id_sesi', '=', 's.id_sesi')
            ->where('t.id_transaksi', $id)
            ->where('s.user_id', $userId)
            ->where('t.status_byr', 'berhasil')
            ->select(
                't.*',
                's.energi_pakai',
                's.durasi',
                's.wkt_mulai',
                's.wkt_selesai',
                's.status as status_sesi'
            )
            ->first();
        if (!$transaksi) {
            abort(404, 'Bukti transaksi tidak ditemukan.');
        }
        return view('pengemudi.pembayaran.bukti', compact('transaksi'));
    }

    // Cetak atau unduh bukti pembayaran dalam bentuk PDF
    public function cetakBukti($id)
    {
        $userId = Auth::guard('pengemudi')->id();
        $transaksi = DB::table('transaksi as t')
            ->join('sesi_charger as s', 't.id_sesi', '=', 's.id_sesi')
            ->where('t.id_transaksi', $id)
            ->where('s.user_id', $userId)
            ->where('t.status_byr', 'berhasil')
            ->select(
                't.*',
                's.energi_pakai',
                's.durasi',
                's.wkt_mulai',
                's.wkt_selesai',
                's.status as status_sesi'
            )
            ->first();
        if (!$transaksi) {
            abort(404, 'Bukti transaksi tidak ditemukan.');
        }
        $pdf = Pdf::loadView(
            'pengemudi.pembayaran.bukti-pdf',
            compact('transaksi')
        )->setPaper('a4', 'portrait');
        return $pdf->download(
            'Bukti-Pembayaran-TRX-' . $transaksi->id_transaksi . '.pdf'
        );
    }
}