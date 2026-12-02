<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Charging Kendaraan</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 25px;
            font-family: Arial, sans-serif;
            background: #f5f6df;
            color: #172b3a;
        }
        .container {
            max-width: 1000px;
            margin: auto;
        }
        .header {
            margin-bottom: 25px;
        }
        .header a {
            color: #147d70;
            text-decoration: none;
        }
        h1 {
            margin-bottom: 8px;
        }
        .info {
            color: #657078;
        }
        .section {
            margin-bottom: 30px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(
                auto-fit,
                minmax(250px, 1fr)
            );
            gap: 18px;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        }
        .card h3 {
            margin-top: 0;
        }
        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            background: #d7f8e3;
            color: #147d42;
            font-size: 13px;
        }
        .badge.busy {
            background: #ffe4df;
            color: #b42318;
        }
        .empty {
            padding: 20px;
            background: white;
            border-radius: 12px;
            color: #657078;
        }
        .button {
            display: inline-block;
            padding: 12px 18px;
            background: #147d70;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: 0.2s;
        }
        .button:hover {
            background: #10665c;
        }
        .button:disabled {
            background: #a0aaa8;
            cursor: not-allowed;
        }
        .price {
            font-size: 20px;
            font-weight: bold;
            color: #147d70;
        }
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            background: white;
            color: #147d70;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.08);
            transition: 0.2s;
        }
        .btn-back:hover {
            background: #147d70;
            color: white;
        }
        .back-icon {
            font-size: 22px;
            line-height: 1;
        }
        /* Ringkasan estimasi charging yang ringkas */
        .estimasi-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin-top: 12px;
        }
        .estimasi-item {
            min-width: 0;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px;
        }
        .estimasi-label { color: #64748b; font-size: 12px; margin-bottom: 6px; }
        .estimasi-value { font-weight: bold; color: #147d70; font-size: 16px; overflow-wrap: anywhere; }
        .estimasi-kwh { color: #172b3a; }
        .target-card { margin-bottom: 18px; }
        .target-card .field { margin-bottom: 10px; }
        .target-card input { padding: 11px; }
        .target-card .info { margin: 8px 0 0; font-size: 12px; }
        @media(max-width: 420px) {
            .estimasi-grid { gap: 7px; }
            .estimasi-item { padding: 10px 8px; }
            .estimasi-value { font-size: 14px; }
        }
        /* Form Charging */
        .form-card {
            max-width: 650px;
            margin-top: 25px;
        }
        .field {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 9px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #d1d5db;
            border-radius: 9px;
            background: white;
            color: #172b3a;
            font-size: 14px;
        }
        input:focus {
            outline: none;
            border-color: #147d70;
        }
        .btn-start {
            width: 100%;
            padding: 14px;
            font-size: 16px;
            margin-top: 5px;
        }
        .notice {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 10px;
            background: #d7f8e3;
            color: #147d42;
        }
        .error {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 10px;
            background: #ffe4df;
            color: #b42318;
        }
        .error ul {
            margin-bottom: 0;
        }
        /* Pilihan Kendaraan dan Charger */
        .pilihan-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }
        .pilihan-card {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 15px;
            padding: 18px;
            cursor: pointer;
            transition: 0.2s;
        }
        .pilihan-card:hover {
            border-color: #159781;
            transform: translateY(-2px);
        }
        .pilihan-card.terpilih {
            border: 2px solid #159781;
            background: #e8f7f3;
        }
        .status-tersedia {
            color: green;
            font-weight: bold;
        }
        .btn-mulai {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            background: #117f70;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-mulai:hover {
            background: #10665c;
        }
        .btn-mulai:disabled {
            background: #999;
            cursor: not-allowed;
        }
        .btn-akhiri {
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            background: #b42318;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-akhiri:hover {
            background: #941b12;
        }
        /* Indikator Circular Energy */
        .energy-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 25px 10px;
        }
        .energy-ring {
            --progress: 0%;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            padding: 12px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            background: conic-gradient(
                from -90deg,
                #22d3ee var(--progress),
                #26384a var(--progress)
            );
            box-shadow:
                0 0 15px rgba(34, 211, 238, 0.5),
                0 0 35px rgba(34, 211, 238, 0.25);
            transition: background 0.5s;
            animation: energyPulse 2s ease-in-out infinite;
        }
        /* Lingkaran energi yang berputar */
        .energy-ring::before {
            content: "";
            position: absolute;
            inset: -9px;
            border-radius: 50%;
            border: 2px dashed rgba(34, 211, 238, 0.65);
            animation: energyRotate 8s linear infinite;
        }
        /* Titik cahaya di lingkaran */
        .energy-ring::after {
            content: "";
            position: absolute;
            top: -5px;
            left: 50%;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #ffffff;
            box-shadow:
                0 0 8px #22d3ee,
                0 0 18px #22d3ee,
                0 0 30px #22d3ee;
            transform: translateX(-50%);
        }
        .energy-inner {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: #102334;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 1;
            box-shadow: inset 0 0 25px rgba(34, 211, 238, 0.15);
        }
        .energy-percent {
            font-size: 42px;
            font-weight: 800;
            color: #67e8f9;
            text-shadow: 0 0 15px rgba(34, 211, 238, 0.8);
        }
        .energy-label {
            color: #bae6fd;
            font-size: 12px;
            letter-spacing: 2px;
            margin-top: 5px;
        }
        .energy-bolt {
            font-size: 25px;
            color: #22d3ee;
            margin-top: 7px;
            text-shadow: 0 0 15px #22d3ee;
            animation: boltGlow 1s ease-in-out infinite alternate;
        }
        @keyframes energyRotate {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }
        @keyframes energyPulse {
            0%, 100% {
                filter: brightness(1);
            }
            50% {
                filter: brightness(1.3);
            }
        }
        @keyframes boltGlow {
            from {
                opacity: 0.6;
                text-shadow: 0 0 5px #22d3ee;
            }
            to {
                opacity: 1;
                text-shadow: 0 0 20px #22d3ee;
            }
        }
        @media (max-width: 600px) {
            .energy-ring {
                width: 190px;
                height: 190px;
            }
            .energy-percent {
                font-size: 36px;
            }
        }
        @media (max-width: 600px) {
            body {
                padding: 15px;
            }
            .pilihan-container {
                grid-template-columns: 1fr;
            }
        }
        .charger.tidak-kompatibel {
            opacity: 0.45;
            cursor: not-allowed;
            background: #f1f1f1;
            border-color: #ccc;
        }
        .charger.tidak-kompatibel:hover {
            transform: none;
            border-color: #ccc;
        }
        .status-kompatibel {
            color: green;
            font-weight: bold;
        }
        .status-tidak-kompatibel {
            color: #b42318;
            font-weight: bold;
        }
        .progress-bar.selesai {
            background: #22c55e !important;
        }
        .btn-akhiri.selesai {
            background: #16a34a !important;
            border-color: #16a34a !important;
            color: white !important;
        }
    </style>
</head>
<body>
    <div class="container">
    
    {{-- Header --}}
    <div class="header">
        <!-- @if (url()->previous() !== route('pengemudi.dashboard'))
            <a href="javascript:history.back()" class="btn-back">
                Kembali
            </a>
        @endif -->
        <h1>Charging Kendaraan ⚡</h1>
        @if ($sesiAktif)
            <p class="info">
                Pantau proses pengisian daya kendaraan Anda.
            </p>
        @else
            <p class="info">
                Pilih kendaraan dan lihat charger yang tersedia.
            </p>
        @endif
    </div>

    {{-- Notifikasi Berhasil --}}
    @if (session('success'))
        <div class="notice">
            {{ session('success') }}
        </div>
    @endif
    {{-- Rincian Biaya Charging --}}
    @if (session('receipt'))
        @php
            $receipt = session('receipt');
        @endphp

        <div class="card section">
            <h2>Rincian Charging ⚡</h2>
            <p>
                Nomor Sesi:
                <strong>{{ $receipt['id_sesi'] }}</strong>
            </p>
            <p>
                Energi Digunakan:
                <strong>{{ number_format($receipt['energi'], 2, ',', '.') }} kWh</strong>
            </p>
            <p>
                Tarif Listrik:
                <strong>
                    Rp{{ number_format($receipt['tarif'], 0, ',', '.') }}/kWh
                </strong>
            </p>
            <p>
                Durasi Charging:
                <strong>{{ $receipt['durasi'] }} menit</strong>
            </p>
            <hr>
            <h3>Total Biaya</h3>
            <div class="price">
                Rp{{ number_format($receipt['total_bayar'], 0, ',', '.') }}
            </div>
            <p class="info">
                Biaya dihitung berdasarkan energi yang digunakan
                dikalikan tarif listrik per kWh.
            </p>
        </div>
    @endif

    {{-- Pesan Error --}}
    @if ($errors->any())
        <div class="error">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    {{-- Informasi Transaksi Belum Dibayar --}}
    @if ($sesiMenungguBayar)
        <div class="notice">
            Anda memiliki tagihan yang belum dibayar.
            Silakan periksa kembali pilihan kendaraan, charger,
            dan jumlah kWh di bawah ini sebelum melanjutkan pembayaran.
        </div>
    @endif

    {{-- Sesi Sudah Dibayar, Menunggu Mulai --}}
    @if ($sesiMenungguMulai)
        <div class="section card">
            <h3>Pembayaran Berhasil! 🎉</h3>
            <p>
                Nomor Sesi:
                <strong>{{ $sesiMenungguMulai->id_sesi }}</strong>
            </p>
            <p>
                Energi Target:
                <strong>
                    {{ number_format($sesiMenungguMulai->energi_pakai, 2, ',', '.') }} kWh
                </strong>
                </p>
            <p>
                Total Pembayaran:
                <strong>
                    Rp {{ number_format($sesiMenungguMulai->jumlah, 0, ',', '.') }}
                </strong>
            </p>
            <p class="info">
                Pembayaran telah berhasil. Tekan tombol di bawah untuk memulai charging.
            </p>
            <form action="{{ route('pengemudi.charging.mulai-aktif') }}"
                method="POST">
                @csrf
                <input type="hidden"
                    name="id_sesi"
                    value="{{ $sesiMenungguMulai->id_sesi }}">
                <button type="submit"
                        class="btn-mulai"
                        onclick="return confirm('Apakah Anda yakin ingin memulai charging?')">
                    ⚡ Mulai Charging
                </button>
            </form>
        </div>
    @endif

    {{-- Sesi Charging Aktif --}}
    @if ($sesiAktif)
        <div class="section card" id="chargingAktif"
            data-target="{{ $sesiAktif->energi_pakai }}">

            <h3>Charging Sedang Berlangsung ⚡</h3>
            <p>
                Nomor Sesi:
                <strong>{{ $sesiAktif->id_sesi }}</strong>
            </p>
            <p>
                Status:
                <span class="badge" id="statusCharging">
                    {{ ucfirst($sesiAktif->status) }}
                </span>
            </p>
            <h3>Progres Pengisian Energi ⚡</h3>
            <div class="energy-container">
                <div class="energy-ring" id="energyRing"
                    style="--progress: 0%;">
                    <div class="energy-inner">
                        <div class="energy-percent" id="persentaseCharging">
                            0%
                        </div>
                        <div class="energy-label">
                            CHARGING
                        </div>
                        <div class="energy-bolt">
                            ⚡
                        </div>
                    </div>
                </div>
            </div>
            <p style="text-align:center;">
                Energi Terisi:
                <strong id="energiTerisi">0.00 kWh</strong>
                /
                {{ number_format($sesiAktif->energi_pakai, 2) }} kWh
            </p>
            <p class="info" style="text-align:center;">
                Progres pengisian ini merupakan simulasi.
            </p>
        </div>
        {{-- Form Akhiri Charging --}}
    <form action="{{ route('pengemudi.charging.end') }}"
        method="POST"
        class="section"
        id="formAkhiriCharging">

        @csrf

        {{-- Menyimpan energi aktual dari progres charging --}}
        <input type="hidden"
            name="energi_terisi"
            id="inputEnergiTerisi"
            value="0">

        <button type="submit"
            class="btn-akhiri"
            onclick="return confirm('Apakah Anda yakin ingin mengakhiri charging?')">
            Selesai Charging
        </button>
    </form>

    @endif

    {{-- Form Mulai Charging --}}
    @if (
        !$sesiAktif &&
        !$sesiMenungguMulai &&
        $kendaraans->count() > 0
    )
        <form
            action="{{ route('pengemudi.charging.start') }}"
            method="POST"
            id="formCharging">
            @csrf
            {{-- Input ID Kendaraan dan Charger --}}
            <input
                type="hidden"
                name="id_kendaraan"
                id="id_kendaraan" 
                value="{{ old('id_kendaraan', $sesiMenungguBayar->id_kendaraan ?? '') }}">

            <input
                type="hidden"
                name="id_charger"
                id="id_charger" 
                value="{{ old('id_charger', $sesiMenungguBayar->id_charger ?? '') }}">
            
                {{-- Pilih Kendaraan --}}
            <h2>Pilih Kendaraan 🚗</h2>
            <div class="pilihan-container">
                @foreach ($kendaraans as $kendaraan)
                    <div
                    class="pilihan-card kendaraan"
                        data-id="{{ $kendaraan->id_kendaraan }}"
                        data-konektor="{{ $kendaraan->id_konektors->implode(',') }}"
                        onclick="pilihKendaraan(this, '{{ $kendaraan->id_kendaraan }}')">
                        <h3>
                            {{ $kendaraan->merk }}
                            {{ $kendaraan->model }}
                        </h3>
                        <p>
                            Nomor Polisi:
                            {{ $kendaraan->no_plat }}
                        </p>
                        <p>
                            Kapasitas Baterai:
                            {{ $kendaraan->kapasitas_baterai }} kWh
                        </p>
                    </div>
                @endforeach
            </div>

            {{-- Pilih Charger --}}
            <h2>Pilih Charger ⚡</h2>
            <div class="pilihan-container">
                @foreach ($chargers as $charger)
                    @if ($charger->tarif && !$charger->sedang_digunakan)
                        <div
                            class="pilihan-card charger"
                            data-id="{{ $charger->id_charger }}"
                            data-konektor="{{ $charger->id_konektor }}"
                            data-tarif="{{ $charger->tarif->harga_per_kwh }}"
                            data-daya="{{ $charger->daya_maks }}"
                            onclick="pilihCharger(this, '{{ $charger->id_charger }}')">
                            <h3>
                                {{ $charger->kd_charger }}
                            </h3>
                            <p>
                                {{ $charger->nama_st }}
                            </p>
                            <p>
                                Daya: {{ $charger->daya_maks }} kW
                            </p>
                            <p>
                                Tipe Konektor: <strong>{{ $charger->nm_konektor }}</strong>
                            </p>
                            <p>
                                Jenis Charging: {{ $charger->jenis_charging }}
                            </p>
                            <span class="status-kecocokan">
                                Menunggu pilihan kendaraan
                            </span>
                            <p>
                                Tarif: Rp{{ number_format(
                                    $charger->tarif->harga_per_kwh,
                                    0,
                                    ',',
                                    '.'
                                ) }}/kWh
                            </p>
                        </div>
                    @endif
                @endforeach
            </div>
            <div class="section card target-card">
                <h2>Target Energi Charging 🔋</h2>
                <div class="field">
                    <label>Energi yang Ingin Diisi (kWh)</label>
                    <input
                        type="number"
                        name="energi_pakai"
                        id="energi_pakai"
                        step="0.01"
                        min="0.01"
                        placeholder="Contoh: 20"
                        value="{{ old('energi_pakai', $sesiMenungguBayar->energi_pakai ?? '') }}"
                        required >
                    <p class="info">Masukkan target energi sebelum memulai charging.</p>
                </div>
                <div class="estimasi-grid">
                    <div class="estimasi-item">
                        <div class="estimasi-label">Energi</div>
                        <div class="estimasi-value estimasi-kwh" id="targetEnergi">0 kWh</div>
                    </div>
                    <div class="estimasi-item">
                        <div class="estimasi-label">Perkiraan Waktu</div>
                        <div class="estimasi-value" id="estimasiWaktu">-</div>
                    </div>
                    <div class="estimasi-item">
                        <div class="estimasi-label">Harga</div>
                        <div class="estimasi-value" id="estimasiBiaya">Rp0</div>
                    </div>
                </div>
                <p class="info" style="margin-top:10px; font-size:12px;">
                    Waktu dan harga merupakan perkiraan; biaya akhir mengikuti energi aktual.
                </p>
                <p class="info" style="font-size:12px;">Tarif: <strong id="tarifPerKwh">-</strong></p>
            </div>
            {{-- Tombol Mulai Charging --}}
            <button
                type="submit"
                class="btn-mulai">
                Bayar
            </button>
        </form>
    @endif
    </div>

{{-- JavaScript --}}
<script>
    let kendaraanDipilih = false;
    let chargerDipilih = false;
    let tarifDipilih = 0;
    let dayaDipilih = 0;

    const inputEnergi = document.getElementById('energi_pakai');
    const tarifPerKwh = document.getElementById('tarifPerKwh');
    const estimasiBiaya = document.getElementById('estimasiBiaya');

    // Memilih kendaraan
    function pilihKendaraan(element, id) {
        document.querySelectorAll('.pilihan-card.kendaraan')
            .forEach(card => card.classList.remove('terpilih'));

        element.classList.add('terpilih');
        document.getElementById('id_kendaraan').value = id;
        kendaraanDipilih = true;

        tarifDipilih = 0;
        dayaDipilih = 0;
        tarifPerKwh.textContent = '-';
        hitungEstimasi();

        const konektorKendaraan = element.dataset.konektor
            .split(',')
            .filter(Boolean);

        document.getElementById('id_charger').value = '';
        chargerDipilih = false;

        document.querySelectorAll('.pilihan-card.charger')
            .forEach(charger => {
                const idKonektor = charger.dataset.konektor;
                const status = charger.querySelector('.status-kecocokan');
                charger.classList.remove('terpilih');
                charger.classList.remove('tidak-kompatibel');

                if (konektorKendaraan.includes(idKonektor)) {
                    status.textContent = 'Kompatibel';
                    status.classList.remove('status-tidak-kompatibel');
                    status.classList.add('status-kompatibel');
                    charger.style.pointerEvents = 'auto';
                } else {
                    charger.classList.add('tidak-kompatibel');
                    status.textContent = 'Tidak kompatibel';
                    status.classList.remove('status-kompatibel');
                    status.classList.add('status-tidak-kompatibel');
                    charger.style.pointerEvents = 'none';
                }
            });
    }

    // Memilih charger
    function pilihCharger(element, id) {
        if (element.classList.contains('tidak-kompatibel')) return;

        if (!kendaraanDipilih) {
            alert('Silakan pilih kendaraan terlebih dahulu!');
            return;
        }

        document.querySelectorAll('.pilihan-card.charger')
            .forEach(card => card.classList.remove('terpilih'));

        element.classList.add('terpilih');
        document.getElementById('id_charger').value = id;
        chargerDipilih = true;

        tarifDipilih = parseFloat(element.dataset.tarif) || 0;
        dayaDipilih = parseFloat(element.dataset.daya) || 0;
        tarifPerKwh.textContent = 'Rp' +
            tarifDipilih.toLocaleString('id-ID') + '/kWh';

        hitungEstimasi();
    }
    // Memulihkan pilihan sebelumnya ketika kembali dari pembayaran
    document.addEventListener('DOMContentLoaded', function () {
        const idKendaraanAwal =
            document.getElementById('id_kendaraan')?.value;
        const idChargerAwal =
            document.getElementById('id_charger')?.value;
        if (idKendaraanAwal) {
            const kendaraanAwal = document.querySelector(
                `.pilihan-card.kendaraan[data-id="${idKendaraanAwal}"]`
            );
            if (kendaraanAwal) {
                pilihKendaraan(kendaraanAwal, idKendaraanAwal);
            }
        }
        if (idChargerAwal) {
            const chargerAwal = document.querySelector(
                `.pilihan-card.charger[data-id="${idChargerAwal}"]`
            );
            if (chargerAwal) {
                pilihCharger(chargerAwal, idChargerAwal);
            }
        }
        hitungEstimasi();
    });
    // Menghitung estimasi biaya
    function hitungEstimasi() {
        if (!inputEnergi || !estimasiBiaya) return;
        const energi = parseFloat(inputEnergi.value) || 0;
        const total = energi * tarifDipilih;
        const waktuEl = document.getElementById('estimasiWaktu');
        const targetEl = document.getElementById('targetEnergi');

        targetEl.textContent = energi.toLocaleString('id-ID', {maximumFractionDigits: 2}) + ' kWh';
        estimasiBiaya.textContent = 'Rp' + Math.round(total).toLocaleString('id-ID');
        if (waktuEl) {
            if (energi > 0 && dayaDipilih > 0) {
                // Perkiraan waktu ideal berdasarkan daya charger (dibulatkan menit).
                const menit = Math.ceil((energi / dayaDipilih) * 60);
                const jam = Math.floor(menit / 60);
                const sisaMenit = menit % 60;
                waktuEl.textContent = jam > 0 ? `${jam} jam ${sisaMenit} mnt` : `${sisaMenit} mnt`;
            } else {
                waktuEl.textContent = '-';
            }
        }
    }
    if (inputEnergi) {
        inputEnergi.addEventListener('input', hitungEstimasi);
    }

    // Validasi form
    const formCharging = document.getElementById('formCharging');
    if (formCharging) {
        formCharging.addEventListener('submit', function(e) {
            if (!kendaraanDipilih || !chargerDipilih) {
                e.preventDefault();
                alert('Silakan pilih kendaraan dan charger terlebih dahulu!');
            }
        });
    }

    // Simulasi progres charging
    document.addEventListener('DOMContentLoaded', function () {
        const charging = document.getElementById('chargingAktif');
        if (!charging) return;

        const target = parseFloat(charging.dataset.target);
        if (!target || target <= 0) return;

        const energyRing = document.getElementById('energyRing');
        const persentase = document.getElementById('persentaseCharging');
        const energiTerisi = document.getElementById('energiTerisi');
        const status = document.getElementById('statusCharging');
        const inputEnergiTerisi = document.getElementById('inputEnergiTerisi');
        const tombolAkhiri = document.querySelector('.btn-akhiri');

        // Menentukan durasi berdasarkan target kWh
        let durasiSimulasi;
        if (target <= 10) {
            durasiSimulasi = 20;
        } else if (target <= 20) {
            durasiSimulasi = 30;
        } else if (target <= 30) {
            durasiSimulasi = 40;
        } else if (target <= 40) {
            durasiSimulasi = 50;
        } else {
            durasiSimulasi = 60;
        }
        const intervalUpdate = 200;
        const totalWaktu = durasiSimulasi * 1000;
        let waktuBerjalan = 0;
        const interval = setInterval(function () {
            waktuBerjalan += intervalUpdate;
            let progres = Math.min(
                (waktuBerjalan / totalWaktu) * 100,
                100
            );
            const energi = target * progres / 100;
            energyRing.style.setProperty('--progress', progres + '%');
            persentase.textContent = Math.floor(progres) + '%';
            energiTerisi.textContent = energi.toFixed(2) + ' kWh';
            if (inputEnergiTerisi) {
                inputEnergiTerisi.value = energi.toFixed(2);
            }
            if (progres >= 100) {
                clearInterval(interval);
                status.textContent = 'Charging Selesai ✓';
                status.style.color = '#16a34a';
                energyRing.style.borderColor = '#22c55e';
                if (tombolAkhiri) {
                    tombolAkhiri.classList.add('selesai');
                    tombolAkhiri.innerHTML = 'Charging Selesai ✓';
                }
            }
        }, intervalUpdate);
    });
</script>
@include('pengemudi.partials.bottom-nav')
</body>
</html>