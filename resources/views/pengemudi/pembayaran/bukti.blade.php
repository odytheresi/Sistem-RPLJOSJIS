<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Bukti Transaksi</title>
    @include('pengemudi.partials.phone-style')
    <style>
        .phone > :not(.screen) a[href*="profile"]{display:none !important}

        .phone *{box-sizing:border-box}
        .phone .hero{height:auto !important;min-height:0 !important;padding-bottom:22px !important}
        .phone .body{margin-top:0 !important;padding-top:16px !important}
        .hero .sub{margin:8px 0 0;font-size:12.5px;line-height:1.5;opacity:.92}
        .phone p{font-size:13px;line-height:1.5}

        .form-card{background:#fff;border:1px solid var(--line);border-radius:20px;padding:16px;box-shadow:0 4px 14px rgba(22,39,72,.05)}

        .sukses{text-align:center;padding:6px 0 14px}
        .centang{width:56px;height:56px;margin:0 auto 10px;border-radius:50%;background:var(--green-soft);color:var(--green-dark);display:grid;place-items:center;font-size:30px;font-weight:800}
        .sukses h2{margin:0 0 4px;font-size:16px;color:var(--green-dark)}
        .sukses p{margin:0;color:var(--muted)}
        .sukses .petunjuk{margin-top:8px;color:var(--green-dark)}

        .d-row{display:flex;justify-content:space-between;gap:14px;padding:11px 0;border-bottom:1px solid var(--line);font-size:13px}
        .d-row span:first-child{color:var(--muted)}
        .d-row strong{text-align:right;font-weight:700;overflow-wrap:anywhere}

        .sheet-total{background:var(--green-soft);border:1.5px solid var(--green);border-radius:16px;padding:12px 14px;margin:14px 0 0;text-align:center}
        .sheet-total small{display:block;color:var(--muted);font-size:12px;margin-bottom:4px}
        .sheet-total strong{color:var(--green-dark);font-size:24px;font-weight:800}

        .buttons{display:flex;flex-direction:column;gap:10px;margin-top:16px}
        .buttons a{display:block;padding:13px;border-radius:16px;text-align:center;font-size:14px;font-weight:700}
        .btn-charging{color:#fff;background:linear-gradient(135deg,var(--green),var(--green-deep));box-shadow:0 10px 22px rgba(61,158,113,.3)}
        .btn-print{color:var(--green-dark);background:#fff;border:1.5px solid var(--green)}

        @media print{
            .buttons,.phone > :not(.screen){display:none !important}
        }
    </style>
</head>
<body class="in-phone">
<div class="phone">
    <div class="screen">

        <!-- HEADER -->
        <div class="hero">
            <div class="hero-top">
                <div>
                    <small>Sistem Manajemen Charging EV</small>
                    <h1>Bukti Transaksi 🧾</h1>
                </div>
            </div>
            <p class="sub">Terima kasih telah menggunakan layanan EV Charging.</p>
        </div>

        <div class="body">
            <div class="form-card">

                <div class="sukses">
                    <div class="centang">✓</div>
                    <h2>PEMBAYARAN BERHASIL</h2>
                    <p>Bukti Transaksi Pembayaran</p>
                    <p class="petunjuk">Status dan detail sesi charging dapat dilihat di menu <strong>Riwayat</strong>.</p>
                </div>

                <div class="d-row"><span>Nomor Transaksi</span><strong>TRX-{{ $transaksi->id_transaksi }}</strong></div>
                <div class="d-row"><span>Nomor Sesi</span><strong>{{ $transaksi->id_sesi }}</strong></div>
                <div class="d-row">
                    <span>Tanggal Pembayaran</span>
                    <strong>{{ \Carbon\Carbon::parse($transaksi->wkt_byr)->translatedFormat('d F Y, H:i:s') }} WIB</strong>
                </div>
                <div class="d-row"><span>Metode Pembayaran</span><strong>{{ $transaksi->mtd_bayar }}</strong></div>
                <div class="d-row">
                    <span>Energi Digunakan</span>
                    <strong>{{ number_format($transaksi->energi_pakai, 2, ',', '.') }} kWh</strong>
                </div>
                <div class="d-row"><span>Status Charging</span><strong>{{ ucfirst($transaksi->status_sesi ?? 'menunggu') }}</strong></div>
                <div class="d-row"><span>Status Pembayaran</span><strong style="color:#15803d;">Berhasil</strong></div>

                <div class="sheet-total">
                    <small>Total Pembayaran</small>
                    <strong>Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}</strong>
                </div>

                <div class="buttons">
                    @if (($transaksi->status_sesi ?? 'menunggu') === 'menunggu')
                        <a href="{{ route('pengemudi.charging.index') }}" class="btn-charging">
                            ⚡ Lanjut Charging
                        </a>
                    @else
                        <a href="{{ route('pengemudi.charging.index') }}" class="btn-charging">
                            ⚡ Kembali ke Menu Charging
                        </a>
                    @endif
                    <a href="{{ route('pengemudi.riwayat.index') }}" class="btn-print">
                        🕘 Lihat Riwayat Sesi
                    </a>
                    <a href="{{ route('pengemudi.pembayaran.bukti.pdf', $transaksi->id_transaksi) }}" class="btn-print">
                        📄 Cetak Bukti PDF
                    </a>
                </div>

            </div>
        </div>
    </div>

    @include('pengemudi.partials.bottom-nav')
</div>
</body>
</html>