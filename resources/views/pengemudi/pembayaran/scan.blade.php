<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Scan QRIS Pembayaran</title>
    @include('pengemudi.partials.phone-style')

    <script src="https://unpkg.com/html5-qrcode"></script>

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

        .form-card{background:#fff;border:1px solid var(--line);border-radius:20px;padding:16px;margin-bottom:16px;box-shadow:0 4px 14px rgba(22,39,72,.05)}
        .info{text-align:center;color:var(--muted);font-size:13px;margin:4px 0}

        .sheet-total{background:var(--green-soft);border:1.5px solid var(--green);border-radius:16px;padding:12px 14px;margin:12px 0;text-align:center}
        .sheet-total small{display:block;color:var(--muted);font-size:12px;margin-bottom:4px}
        .sheet-total strong{color:var(--green-dark);font-size:24px;font-weight:800}

        #reader{width:100%;overflow:hidden;border-radius:16px;border:1px solid var(--line)}

        .status{padding:12px 14px;border-radius:14px;background:var(--green-soft);color:var(--green-dark);text-align:center;margin-top:14px;font-size:13px;line-height:1.5}
        .status.success{background:#dcfce7;color:#166534}
        .status.error{background:#ffe4df;color:#b42318}

        .btn-aksi,.back{display:block;width:100%;margin-top:12px;padding:14px;border:0;border-radius:16px;font:inherit;font-size:15px;font-weight:700;text-align:center;cursor:pointer}
        .confirm{color:#fff;background:linear-gradient(135deg,var(--green),var(--green-deep));box-shadow:0 10px 22px rgba(61,158,113,.3)}
        .confirm:disabled{background:#999;box-shadow:none;cursor:not-allowed}
        .restart{color:#fff;background:var(--green-dark)}
        .simulasi{color:var(--green-dark);background:#fff;border:1.5px dashed var(--green)}
        .simulasi:disabled{opacity:.6;cursor:not-allowed}
        .simulasi-note{margin:6px 0 0;text-align:center;font-size:11.5px;color:var(--muted)}
        .back{background:#fff;color:var(--text,#172033);border:1px solid var(--line)}
        .hidden{display:none}
    </style>
</head>
<body class="in-phone">
<div class="phone">
    <div class="screen">

        <!-- HEADER -->
        <div class="hero">
            <div class="hero-top">
                <div class="top-row">
                    <a href="{{ route('pengemudi.pembayaran.index') }}" class="back-btn" title="Kembali" aria-label="Kembali">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                    </a>
                    <div>
                        <small>Sistem Manajemen Charging EV</small>
                        <h1>Pembayaran QRIS 📷</h1>
                    </div>
                </div>
            </div>
            <p class="sub">Arahkan kamera HP ke QR Code yang tampil pada mesin charger.</p>
        </div>

        <div class="body">

            @if($errors->any())
                <div class="status error" style="margin-bottom:16px">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="form-card">
                <p class="info">Nomor Transaksi: {{ $transaksi->id_transaksi }}</p>
                <div class="sheet-total">
                    <small>Total Tagihan</small>
                    <strong>Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="form-card">
                <div id="reader"></div>
                <div id="status" class="status">Mengaktifkan kamera...</div>

                <!-- Tombol simulasi: bayar tanpa scan QR -->
                <button type="button" id="simulasiButton" class="btn-aksi simulasi">
                    ✅ Simulasi Sudah Bayar (Tanpa Scan)
                </button>
                <p class="simulasi-note">Khusus simulasi. Pembayaran dianggap berhasil tanpa memindai QR Code.</p>

                <button type="button" id="restartButton" class="btn-aksi restart hidden">
                    Buka Kamera
                </button>

                <form id="paymentForm"
                      action="{{ route('pengemudi.pembayaran.qr.konfirmasi', $transaksi->id_transaksi) }}"
                      method="POST">
                    @csrf
                    <input type="hidden" name="scanned_qr" id="scannedQr">
                    <button type="submit" id="confirmButton" class="btn-aksi confirm" disabled>
                        Konfirmasi Pembayaran
                    </button>
                </form>

                <a href="{{ route('pengemudi.pembayaran.index') }}" class="back">Kembali</a>
            </div>

        </div>
    </div>

    @include('pengemudi.partials.bottom-nav')
</div>

@php
    $expectedQr = 'EVCHARGING|TRX=' . $transaksi->id_transaksi
        . '|AMOUNT=' . number_format((float) $transaksi->jumlah, 2, '.', '');
@endphp

<script>
    const expectedQr = {{ Illuminate\Support\Js::from($expectedQr) }};
    const statusElement = document.getElementById('status');
    const confirmButton = document.getElementById('confirmButton');
    const restartButton = document.getElementById('restartButton');
    const simulasiButton = document.getElementById('simulasiButton');
    const scannedQrInput = document.getElementById('scannedQr');
    const paymentForm = document.getElementById('paymentForm');
    let scanner = null;
    let scannerRunning = false;
    let validQrFound = false;
    function showStatus(message, type = '') {
        statusElement.textContent = message;
        statusElement.className = 'status ' + type;
    }

    async function startScanner() {
        if (scannerRunning || validQrFound) return;
        restartButton.classList.add('hidden');
        showStatus('Meminta izin kamera...');
        try {
            if (!window.Html5Qrcode) {
                throw new Error('Library scanner belum dimuat.');
            }
            if (!scanner) {
                scanner = new Html5Qrcode('reader');
            }
            await scanner.start(
                { facingMode: 'environment' },
                {
                    fps: 10,
                    qrbox: { width: 230, height: 230 }
                },
                async (decodedText) => {
                    if (validQrFound) return;
                    if (decodedText.trim() === expectedQr) {
                        validQrFound = true;
                        scannedQrInput.value = decodedText;
                        showStatus(
                            'QR Code sesuai! Silakan konfirmasi pembayaran.',
                            'success'
                        );
                        confirmButton.disabled = false;
                        if (scannerRunning) {
                            await scanner.stop();
                            scannerRunning = false;
                        }
                    } else {
                        showStatus(
                            'QR Code tidak sesuai dengan transaksi ini.',
                            'error'
                        );
                    }
                }
            );
            scannerRunning = true;
            showStatus(
                'Kamera aktif. Arahkan ke QR Code mesin charger.'
            );
        } catch (error) {
            console.error(error);
            showStatus(
                'Kamera gagal dibuka. Periksa izin kamera dan koneksi internet.',
                'error'
            );
            restartButton.classList.remove('hidden');
        }
    }

    // Simulasi: anggap QR sudah discan, lalu kirim form pembayaran
    async function simulasiBayar() {
        simulasiButton.disabled = true;
        confirmButton.disabled = true;
        validQrFound = true;
        scannedQrInput.value = expectedQr;
        showStatus('Memproses pembayaran simulasi...', 'success');

        try {
            if (scanner && scannerRunning) {
                await scanner.stop();
                scannerRunning = false;
            }
        } catch (e) {
            console.error(e);
        }

        paymentForm.submit();
    }

    restartButton.addEventListener('click', startScanner);
    simulasiButton.addEventListener('click', simulasiBayar);
    startScanner();
</script>
</body>
</html>