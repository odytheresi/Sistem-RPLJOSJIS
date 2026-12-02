
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan QRIS Pembayaran</title>

    <script src="https://unpkg.com/html5-qrcode"></script>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            margin: 0;
            padding: 25px 15px;
            background: #f1f5f9;
            color: #1e293b;
        }
        .container {
            max-width: 500px;
            margin: auto;
        }
        .card {
            background: white;
            padding: 22px;
            border-radius: 14px;
            margin-bottom: 18px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }
        h2 {
            margin-top: 0;
            text-align: center;
        }
        .amount {
            text-align: center;
            color: #16a34a;
            font-size: 27px;
            font-weight: bold;
            margin: 15px 0;
        }
        .info {
            text-align: center;
            color: #64748b;
            font-size: 14px;
        }
        #reader {
            width: 100%;
            overflow: hidden;
            border-radius: 10px;
        }
        .status {
            padding: 13px;
            border-radius: 8px;
            background: #eff6ff;
            color: #1d4ed8;
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }
        .status.success {
            background: #dcfce7;
            color: #166534;
        }
        .status.error {
            background: #fee2e2;
            color: #991b1b;
        }
        button, .back {
            display: block;
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            margin-top: 15px;
            font-size: 15px;
            font-weight: bold;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
        }
        .confirm {
            background: #16a34a;
            color: white;
        }
        .confirm:disabled {
            background: #94a3b8;
            cursor: not-allowed;
        }
        .restart {
            background: #2563eb;
            color: white;
        }
        .back {
            background: #e2e8f0;
            color: #334155;
        }
        .hidden {
            display: none;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <h2>Pembayaran QRIS</h2>
        <p class="info">
            Nomor Transaksi: {{ $transaksi->id_transaksi }}
        </p>
        <p class="info">Total Tagihan</p>
        <div class="amount">
            Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}
        </div>
        <p class="info">
            Arahkan kamera HP ke QR Code yang tampil pada mesin charger.
        </p>
    </div>
    <div class="card">
        <div id="reader"></div>
        <div id="status" class="status">
            Mengaktifkan kamera...
        </div>
        <button type="button" id="restartButton"
                class="restart hidden">
            Buka Kamera
        </button>
        <form id="paymentForm"
              action="{{ route('pengemudi.pembayaran.qr.konfirmasi', $transaksi->id_transaksi) }}"
              method="POST">
            @csrf
            <input type="hidden"
                   name="scanned_qr"
                   id="scannedQr">
            <button type="submit"
                    id="confirmButton"
                    class="confirm"
                    disabled>
                Konfirmasi Pembayaran
            </button>
        </form>
        <a href="{{ route('pengemudi.pembayaran.index') }}"
           class="back">
            Kembali
        </a>
    </div>
</div>
@include('pengemudi.partials.bottom-nav')
@php
    $expectedQr = 'EVCHARGING|TRX=' . $transaksi->id_transaksi
        . '|AMOUNT=' . number_format((float) $transaksi->jumlah, 2, '.', '');
@endphp

<script>
    const expectedQr = {{ Illuminate\Support\Js::from($expectedQr) }};
    const statusElement = document.getElementById('status');
    const confirmButton = document.getElementById('confirmButton');
    const restartButton = document.getElementById('restartButton');
    const scannedQrInput = document.getElementById('scannedQr');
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
    restartButton.addEventListener('click', startScanner);
    startScanner();
</script>
</body>
</html>
