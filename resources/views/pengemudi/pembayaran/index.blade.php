<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Pembayaran Charging</title>
    @include('pengemudi.partials.phone-style')
    <style>
        .phone > :not(.screen) a[href*="profile"]{display:none !important}

        .phone *{box-sizing:border-box}
        .phone .hero{height:auto !important;min-height:0 !important;padding-bottom:22px !important}
        .phone .body{margin-top:0 !important;padding-top:16px !important}
        .hero .sub{margin:8px 0 0;font-size:12.5px;line-height:1.5;opacity:.92}
        .phone p{font-size:13px;line-height:1.5}

        .top-row{display:flex;align-items:center;gap:12px}
        .back-btn{width:40px;height:40px;border-radius:14px;background:rgba(255,255,255,.2);color:#fff;display:grid;place-items:center;flex-shrink:0}
        .back-btn:hover{background:rgba(255,255,255,.32)}
        .back-btn svg{width:20px;height:20px}

        .notice,.error-box,.empty{padding:14px 16px;margin-bottom:16px;border-radius:18px;font-size:13px;line-height:1.6}
        .notice{background:var(--green-soft);color:var(--green-dark)}
        .error-box{background:#ffe4df;color:#b42318}
        .error-box p{margin:2px 0}
        .empty{background:#fff;border:1px solid var(--line);color:var(--muted);text-align:center;padding:36px 20px}

        .form-card{background:#fff;border:1px solid var(--line);border-radius:20px;padding:16px;box-shadow:0 4px 14px rgba(22,39,72,.05)}
        .form-card h2{margin:0 0 6px;font-size:16px}

        .d-row{display:flex;justify-content:space-between;gap:14px;padding:11px 0;border-bottom:1px solid var(--line);font-size:13px}
        .d-row span:first-child{color:var(--muted)}
        .d-row strong{text-align:right;font-weight:700;overflow-wrap:anywhere}

        .sheet-total{background:var(--green-soft);border:1.5px solid var(--green);border-radius:16px;padding:12px 14px;margin:14px 0}
        .sheet-total small{display:block;color:var(--muted);font-size:12px;margin-bottom:4px}
        .sheet-total strong{color:var(--green-dark);font-size:22px;font-weight:800}

        .form-card label{display:block;margin:6px 0 8px;font-size:13px;font-weight:700}
        .form-card select{width:100%;padding:12px 14px;border:1px solid var(--line);border-radius:14px;background:#fff;font:inherit;font-size:14px;color:inherit}
        .form-card select:focus{outline:none;border-color:var(--green)}

        .btn-mulai{width:100%;margin-top:16px;padding:14px;border:0;border-radius:16px;font:inherit;font-size:15px;font-weight:700;color:#fff;cursor:pointer;background:linear-gradient(135deg,var(--green),var(--green-deep));box-shadow:0 10px 22px rgba(61,158,113,.3)}
        .btn-mulai:hover{filter:brightness(1.06)}
    </style>
</head>
<body class="in-phone">
<div class="phone">
    <div class="screen">

        <!-- HEADER -->
        <div class="hero">
            <div class="hero-top">
                <div class="top-row">
                    <a href="{{ route('pengemudi.charging.index') }}" class="back-btn" title="Kembali" aria-label="Kembali">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                    </a>
                    <div>
                        <small>Sistem Manajemen Charging EV</small>
                        <h1>Pembayaran 💳</h1>
                    </div>
                </div>
            </div>
            <p class="sub">Periksa rincian tagihan, lalu pilih metode pembayaran.</p>
        </div>

        <div class="body">

            @if(session('success'))
                <div class="notice">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="error-box">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if($transaksi)
                <div class="form-card">
                    <h2>Rincian Tagihan</h2>

                    <div class="d-row"><span>Nomor Transaksi</span><strong>{{ $transaksi->id_transaksi }}</strong></div>
                    <div class="d-row"><span>Nomor Sesi</span><strong>{{ $transaksi->id_sesi }}</strong></div>
                    <div class="d-row"><span>Energi Digunakan</span><strong>{{ number_format($transaksi->energi_pakai, 2, ',', '.') }} kWh</strong></div>
                    <div class="d-row"><span>Durasi Charging</span><strong>{{ $transaksi->durasi }} menit</strong></div>
                    <div class="d-row"><span>Status Pembayaran</span><strong>{{ ucfirst($transaksi->status_byr) }}</strong></div>

                    <div class="sheet-total">
                        <small>Total Pembayaran</small>
                        <strong>Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}</strong>
                    </div>

                    <form action="{{ route('pengemudi.pembayaran.bayar', $transaksi->id_transaksi) }}" method="POST">
                        @csrf
                        <label for="mtd_bayar">Pilih Metode Pembayaran</label>
                        <select name="mtd_bayar" id="mtd_bayar" required>
                            <option value="">-- Pilih Metode Pembayaran --</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="DANA">DANA</option>
                            <option value="OVO">OVO</option>
                            <option value="GoPay">GoPay</option>
                            <option value="Tunai">Tunai melalui Operator</option>
                            <option value="QRIS">QRIS</option>
                        </select>
                        <button type="submit" class="btn-mulai">Bayar Sekarang</button>
                    </form>
                </div>
            @else
                <div class="empty">Belum ada pembayaran.</div>
            @endif

        </div>
    </div>

    @include('pengemudi.partials.bottom-nav')
</div>
</body>
</html>