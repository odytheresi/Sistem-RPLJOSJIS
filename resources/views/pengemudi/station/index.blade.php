
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Station Charging</title>

    <!-- Leaflet Map -->
    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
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
        .header h2 {
            margin-bottom: 8px;
        }
        .header p {
            color: #64748b;
        }
        .station-card {
            background: white;
            padding: 22px;
            border-radius: 14px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }
        .station-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .station-header h3 {
            margin: 0;
        }
        .address {
            color: #64748b;
            margin: 12px 0;
        }
        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: capitalize;
        }
        .aktif {
            background: #dcfce7;
            color: #15803d;
        }
        .nonaktif {
            background: #fee2e2;
            color: #b91c1c;
        }
        .maintenance {
            background: #fef3c7;
            color: #b45309;
        }
        .map-title,
        .charger-title {
            margin: 22px 0 12px;
        }
        .map {
            height: 300px;
            width: 100%;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }
        .charger-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 15px;
        }
        .charger-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 17px;
            background: #fafafa;
            cursor: pointer;
            transition: 0.2s;
        }
        .charger-card:hover {
            border-color: #2563eb;
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .charger-card h4 {
            margin: 0 0 12px;
            color: #172b3a;
        }
        .charger-card p {
            margin: 8px 0;
            font-size: 14px;
            color: #475569;
        }
        .click-info {
            margin-top: 12px;
            color: #2563eb;
            font-size: 13px;
            font-weight: bold;
        }
        .empty {
            background: white;
            padding: 25px;
            text-align: center;
            border-radius: 12px;
            color: #64748b;
        }
        .back-button {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 16px;
            background: #172b3a;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        /* Modal Detail */
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            inset: 0;
            background: rgba(0,0,0,0.55);
            justify-content: center;
            align-items: center;
            padding: 15px;
        }
        .modal-content {
            background: white;
            width: 100%;
            max-width: 430px;
            padding: 25px;
            border-radius: 15px;
            position: relative;
            animation: muncul 0.2s ease;
        }
        @keyframes muncul {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .close {
            position: absolute;
            right: 18px;
            top: 12px;
            font-size: 25px;
            cursor: pointer;
            color: #64748b;
        }
        .modal-content h3 {
            margin-top: 5px;
            margin-bottom: 20px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }
        .detail-row span:first-child {
            color: #64748b;
        }
        .detail-row strong {
            text-align: right;
        }
        .start-button {
            display: block;
            width: 100%;
            padding: 13px;
            margin-top: 22px;
            background: #172b3a;
            color: white;
            text-decoration: none;
            text-align: center;
            border-radius: 9px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }
        .start-button.disabled {
            background: #94a3b8;
            cursor: not-allowed;
            pointer-events: none;
        }
        @media (max-width: 600px) {
            body {
                padding: 15px;
            }
            .map {
                height: 250px;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <a href="{{ route('pengemudi.dashboard') }}" class="back-button">
        ← Kembali ke Beranda
    </a>
    <div class="header">
        <h2>Station Charging 📍</h2>
        <p>Informasi lokasi stasiun dan charger yang tersedia.</p>
    </div>
    @forelse ($stations as $stationGroup)
        @php
            $station = $stationGroup->first();
        @endphp
        <div class="station-card">
            <div class="station-header">
                <h3>{{ $station->nama_st }}</h3>
                <span class="status {{ $station->status_station }}">
                    {{ $station->status_station }}
                </span>
            </div>
            <p class="address">
                📍 {{ $station->alamat }}
            </p>

            <!-- MAP STATION -->
            <h4 class="map-title">📍 Lokasi Stasiun</h4>
            <div
                class="map station-map"
                id="map-{{ $loop->index }}"
                data-lat="{{ $station->latitude ?? '-7.5562' }}"
                data-lng="{{ $station->longitude ?? '110.8317' }}"
                data-name="{{ $station->nama_st }}"
                data-address="{{ $station->alamat }}"
            ></div>

            <!-- DAFTAR CHARGER -->
            <h4 class="charger-title">⚡ Daftar Charger</h4>
            <div class="charger-grid">
                @forelse ($stationGroup as $charger)
                    @if ($charger->id_charger)
                        <div
                            class="charger-card"
                            role="button"
                            tabindex="0"
                            onclick="bukaDetail(this)"
                            onkeydown="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); bukaDetail(this); }"
                            data-kode="{{ $charger->kd_charger }}"
                            data-daya="{{ $charger->daya_maks }}"
                            data-konektor="{{ $charger->nm_konektor ?? '-' }}"
                            data-jenis="{{ $charger->jenis_charging ?? '-' }}"
                            data-status="{{ $charger->status_charger }}"
                            data-station="{{ $station->nama_st }}" >
                            <h4>⚡ {{ $charger->kd_charger }}</h4>
                            <p>
                                <strong>Daya Maksimal:</strong>
                                {{ $charger->daya_maks }} kW
                            </p>
                            <p>
                                <strong>Konektor:</strong>
                                {{ $charger->nm_konektor ?? '-' }}
                            </p>
                            <p>
                                <strong>Jenis Charging:</strong>
                                {{ $charger->jenis_charging ?? '-' }}
                            </p>
                            <p>
                                <strong>Status Charger:</strong>
                                <span class="status {{ $charger->status_charger }}">
                                    {{ $charger->status_charger }}
                                </span>
                            </p>
                            <div class="click-info">
                                Lihat Detail →
                            </div>
                        </div>
                    @endif
                @empty
                    <p>Belum ada charger di stasiun ini.</p>
                @endforelse
            </div>
        </div>
    @empty
        <div class="empty">
            Belum ada data stasiun charging.
        </div>
    @endforelse
</div>

<!-- POP-UP DETAIL CHARGER -->
<div class="modal" id="detailModal" onclick="tutupJikaLuar(event)">
    <div class="modal-content">
        <span class="close" onclick="tutupDetail()">&times;</span>
        <h3>⚡ Detail Charger</h3>
        <div class="detail-row">
            <span>Kode Charger</span>
            <strong id="detailKode">-</strong>
        </div>
        <div class="detail-row">
            <span>Nama Stasiun</span>
            <strong id="detailStation">-</strong>
        </div>
        <div class="detail-row">
            <span>Daya Maksimal</span>
            <strong id="detailDaya">-</strong>
        </div>
        <div class="detail-row">
            <span>Jenis Konektor</span>
            <strong id="detailKonektor">-</strong>
        </div>
        <div class="detail-row">
            <span>Jenis Charging</span>
            <strong id="detailJenis">-</strong>
        </div>
        <div class="detail-row">
            <span>Status Charger</span>
            <strong id="detailStatus">-</strong>
        </div>
        <a href="{{ route('pengemudi.charging.index') }}"
           id="tombolCharging"
           class="start-button">
            Mulai Charging ⚡
        </a>
    </div>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Membuat Map untuk setiap stasiun
    document.querySelectorAll('.station-map').forEach(function(element) {
        const lat = parseFloat(element.dataset.lat);
        const lng = parseFloat(element.dataset.lng);
        const map = L.map(element).setView([lat, lng], 16);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);
        L.marker([lat, lng])
            .addTo(map)
            .bindPopup(
                '<b>' + element.dataset.name + '</b><br>' +
                element.dataset.address
            )
            .openPopup();
    });

    // Membuka detail charger
    function bukaDetail(card) {
        const kode = card.dataset.kode;
        const daya = card.dataset.daya;
        const konektor = card.dataset.konektor;
        const jenis = card.dataset.jenis;
        const status = card.dataset.status;
        const station = card.dataset.station;

        document.getElementById('detailKode').textContent = kode;
        document.getElementById('detailStation').textContent = station;
        document.getElementById('detailDaya').textContent = daya + ' kW';
        document.getElementById('detailKonektor').textContent = konektor;
        document.getElementById('detailJenis').textContent = jenis;
        document.getElementById('detailStatus').textContent = status;
        const tombol = document.getElementById('tombolCharging');
        if (status.toLowerCase() === 'aktif') {
            tombol.classList.remove('disabled');
            tombol.textContent = 'Mulai Charging ⚡';
            tombol.href = "{{ route('pengemudi.charging.index') }}";
        } else {
            tombol.classList.add('disabled');
            tombol.textContent = 'Charger Tidak Tersedia';
            tombol.removeAttribute('href');
        }
        document.getElementById('detailModal').style.display = 'flex';
    }

    // Menutup pop-up
    function tutupDetail() {
        document.getElementById('detailModal').style.display = 'none';
    }
    function tutupJikaLuar(event) {
        if (event.target.id === 'detailModal') {
            tutupDetail();
        }
    }

    // Menutup pop-up dengan tombol ESC
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            tutupDetail();
        }
    });
</script>
@include('pengemudi.partials.bottom-nav')
</body>
</html>
