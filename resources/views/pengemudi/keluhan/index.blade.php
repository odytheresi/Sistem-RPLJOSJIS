
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keluhan Pengemudi</title>

    {{-- Leaflet Map --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            margin: 0;
            padding: 30px;
            background: #f4f6f9;
            color: #333;
        }
        .container {
            max-width: 1100px;
            margin: auto;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #2563eb;
            text-decoration: none;
        }
        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.06);
            margin-bottom: 25px;
        }
        h2, h3 {
            margin-top: 0;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }
        textarea {
            resize: vertical;
            min-height: 120px;
        }
        #map {
            height: 350px;
            width: 100%;
            border-radius: 10px;
            margin-top: 10px;
            border: 1px solid #ddd;
            z-index: 1;
        }
        .map-info {
            margin-top: 10px;
            color: #666;
            font-size: 14px;
        }
        button {
            background: #2563eb;
            color: white;
            padding: 12px 22px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
        }
        button:hover {
            background: #1d4ed8;
        }
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .alert-error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }
        .table-wrapper {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #e5e7eb;
            text-align: left;
        }
        th {
            background: #f3f4f6;
        }
        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }
        .menunggu {
            background: #fef3c7;
            color: #92400e;
        }
        .diproses {
            background: #dbeafe;
            color: #1e40af;
        }
        .selesai {
            background: #d1fae5;
            color: #065f46;
        }
        .ditolak {
            background: #fee2e2;
            color: #991b1b;
        }
        .pagination {
            margin-top: 20px;
        }
        @media(max-width: 600px) {
            body {
                padding: 15px;
            }
            .card {
                padding: 18px;
            }
        }
        /* Pin lokasi pengemudi dan stasiun */
        .pin-map {
            width: 18px;
            height: 18px;
            border-radius: 50% 50% 50% 0;
            transform: rotate(-45deg);
            border: 3px solid white;
            box-shadow: 0 2px 6px rgba(0,0,0,0.4);
        }
        .pin-biru {
            background: #2563eb;
        }
        .pin-merah {
            background: #dc2626;
        }
        
        .btn-kembali {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 18px;
            background: #ffffff;
            color: #333;
            border: 1px solid #ddd;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: 0.2s;
        }
        .btn-kembali:hover {
            background: #f0f0f0;
            color: #000;
        }

    </style>
</head>
<body>

<div class="container">
    {{-- Form Keluhan --}}
    <div class="card">
        <div style="margin-bottom:15px;">
            <a href="javascript:history.back()" class="btn-kembali">
                Kembali
            </a>
        </div>
        <h2>Form Keluhan</h2>
        <p>Silakan sampaikan kendala yang terjadi pada stasiun charging.</p>
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="alert-success" style="background:#fee2e2;color:#991b1b;">
                Terdapat kesalahan pada pengisian form. Silakan periksa kembali.
            </div>
        @endif
        <form action="{{ route('pengemudi.keluhan.store') }}" method="POST">
            @csrf

            {{-- Pilih Stasiun --}}
            <div class="form-group">
                <label for="id_station">Lokasi Stasiun</label>
                <select name="id_station" id="id_station" required>
                    <option value="">-- Pilih Lokasi Stasiun --</option>
                    @foreach($stations as $station)
                        <option
                            value="{{ $station->id_station }}"
                            data-lat="{{ $station->latitude }}"
                            data-lng="{{ $station->longitude }}"
                            data-alamat="{{ $station->alamat }}"
                            {{ old('id_station') == $station->id_station ? 'selected' : '' }}
                        >
                            {{ $station->nama_st }} - {{ $station->alamat }}
                        </option>
                    @endforeach
                </select>
                @error('id_station')
                    <div class="alert-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Peta --}}
            <div class="form-group">
                <label>Lokasi Stasiun pada Peta</label>
                <div id="map" style="height: 400px; width: 100%; border-radius: 12px;"></div>
                <div id="mapInfo" style="margin-top:10px; font-size:14px;"></div>
                    Pilih stasiun terlebih dahulu untuk melihat lokasinya pada peta.
                </div>
            </div>

            {{-- Pilih Charger --}}
            <div class="form-group">
                <label for="id_charger">Jenis Charger</label>
                <select name="id_charger" id="id_charger" required disabled>
                    <option value="">-- Pilih Jenis Charger --</option>
                </select>
                @error('id_charger')
                    <div class="alert-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Isi Keluhan --}}
            <div class="form-group">
                <label for="isi_pengaduan">Isi Keluhan</label>
                <textarea
                    name="isi_pengaduan"
                    id="isi_pengaduan"
                    placeholder="Tuliskan kendala yang terjadi pada stasiun atau charger..."
                    required
                >{{ old('isi_pengaduan') }}</textarea>

                @error('isi_pengaduan')
                    <div class="alert-error">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit">Kirim Keluhan</button>
        </form>
    </div>
</div>

{{-- Leaflet JS --}}
<script>
    const stations = @json($stations);
    const chargers = @json($chargers);
    console.log('Data stations:', stations);
    console.log('Data chargers:', chargers);
    console.log('Dropdown stasiun:', dropdownStasiun);
    console.log('Dropdown charger:', document.getElementById('id_charger'));
    const map = L.map('map').setView([-7.5661230, 110.8234560], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    // PIN BIRU: Lokasi Pengemudi
    const iconPengemudi = L.divIcon({
        className: '',
        html: '<div style="width:18px;height:18px;background:#2563eb;border:3px solid white;border-radius:50%;box-shadow:0 2px 6px rgba(0,0,0,0.4);"></div>',
        iconSize: [18, 18],
        iconAnchor: [9, 9]
    });

    // PIN MERAH: Lokasi Stasiun
    const iconStasiun = L.divIcon({
        className: '',
        html: '<div style="width:18px;height:18px;background:#dc2626;border:3px solid white;border-radius:50%;box-shadow:0 2px 6px rgba(0,0,0,0.4);"></div>',
        iconSize: [18, 18],
        iconAnchor: [9, 9]
    });

    let markerPengemudi = null;
    let markerStasiun = [];
    let lokasiPengemudi = null;
    const mapInfo = document.getElementById('mapInfo');
    const dropdownStasiun = document.getElementById('id_station');

    // Menghitung jarak antara dua lokasi (km)
    function hitungJarak(lat1, lon1, lat2, lon2) {
        const R = 6371;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a =
            Math.sin(dLat / 2) * Math.sin(dLat / 2) +
            Math.cos(lat1 * Math.PI / 180) *
            Math.cos(lat2 * Math.PI / 180) *
            Math.sin(dLon / 2) * Math.sin(dLon / 2);
        return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    }

    // Menampilkan seluruh stasiun di peta
    function tampilkanStasiun() {
        markerStasiun.forEach(marker => map.removeLayer(marker));
        markerStasiun = [];
        stations.forEach(stasiun => {
            const lat = parseFloat(stasiun.latitude);
            const lng = parseFloat(stasiun.longitude);
            if (isNaN(lat) || isNaN(lng)) return;
            const marker = L.marker([lat, lng], {
                icon: iconStasiun
            }).addTo(map);
            marker.bindPopup(
                '<b>' + stasiun.nama_st + '</b><br>' +
                (stasiun.alamat ?? '')
            );
            markerStasiun.push(marker);
        });
    }

    // Memilih stasiun pada dropdown
    function pilihStasiun(id) {
        const stasiun = stations.find(s => String(s.id_station) === String(id));
        if (!stasiun) return;
        const lat = parseFloat(stasiun.latitude);
        const lng = parseFloat(stasiun.longitude);
        map.setView([lat, lng], 16);
        const marker = markerStasiun.find(m => {
            const posisi = m.getLatLng();
            return posisi.lat === lat && posisi.lng === lng;
        });
        if (marker) marker.openPopup();
    }

    // Mengurutkan stasiun berdasarkan jarak dari pengemudi
    function urutkanStasiunTerdekat(lat, lng) {
        const stasiunUrut = stations.map(stasiun => {
            return {
                ...stasiun,
                jarak: hitungJarak(
                    lat,
                    lng,
                    parseFloat(stasiun.latitude),
                    parseFloat(stasiun.longitude)
                )
            };
        }).sort((a, b) => a.jarak - b.jarak);
        if (!dropdownStasiun) return;
        const pilihanSebelumnya = dropdownStasiun.value;
        dropdownStasiun.innerHTML =
            '<option value="">-- Pilih Stasiun --</option>';
        stasiunUrut.forEach(stasiun => {
            const option = document.createElement('option');
            option.value = stasiun.id_station;
            option.textContent = stasiun.nama_st +
                ' (' + stasiun.jarak.toFixed(2) + ' km)';
            dropdownStasiun.appendChild(option);
        });

        // Mempertahankan pilihan stasiun sebelumnya
        if (
            pilihanSebelumnya &&
            stations.some(s => String(s.id_station) === String(pilihanSebelumnya))
        ) {
            dropdownStasiun.value = pilihanSebelumnya;
        } else if (stasiunUrut.length > 0) {
            dropdownStasiun.value = stasiunUrut[0].id_station;
        }

        // Memperbarui dropdown charger
        filterCharger();
    }

    // Mengisi dropdown charger berdasarkan stasiun
    function filterCharger() {
        const dropdownCharger = document.getElementById('id_charger');
        if (!dropdownCharger || !dropdownStasiun) return;
        const idStasiun = dropdownStasiun.value;

        // Mengosongkan pilihan charger sebelumnya
        dropdownCharger.innerHTML =
            '<option value="">-- Pilih Jenis Charger --</option>';

        // Jika stasiun belum dipilih
        if (!idStasiun) {
            dropdownCharger.disabled = true;
            return;
        }

        // Mengambil charger sesuai stasiun
        const chargerSesuai = chargers.filter(charger =>
            String(charger.id_station) === String(idStasiun)
        );

        console.log('Stasiun dipilih:', idStasiun);
        console.log('Charger yang sesuai:', chargerSesuai);

        // Jika charger tidak tersedia
        if (chargerSesuai.length === 0) {
            dropdownCharger.innerHTML =
                '<option value="">-- Charger Tidak Tersedia --</option>';
            dropdownCharger.disabled = true;
            return;
        }

        // Menampilkan charger yang tersedia
        chargerSesuai.forEach(charger => {
            const option = document.createElement('option');
            option.value = charger.id_charger;
            option.textContent =
                charger.kd_charger +
                ' - ' +
                charger.nm_konektor +
                ' (' +
                charger.jenis_charging +
                ', ' +
                charger.daya_maks +
                ' kW)';
            dropdownCharger.appendChild(option);
        });

        // Mengaktifkan dropdown charger
        dropdownCharger.disabled = false;
    }

    // Event ketika stasiun dipilih
    dropdownStasiun.addEventListener('change', function () {
        pilihStasiun(this.value);
        filterCharger();
    });

    // Deteksi lokasi GPS pengemudi
    function deteksiLokasiPengemudi() {
        if (!navigator.geolocation) {
            if (mapInfo) {
                mapInfo.innerHTML = 'Browser tidak mendukung GPS.';
            }
            return;
        }
        if (mapInfo) {
            mapInfo.innerHTML = 'Sedang mendeteksi lokasi Anda...';
        }
        navigator.geolocation.getCurrentPosition(
            function(posisi) {
                const lat = posisi.coords.latitude;
                const lng = posisi.coords.longitude;
                lokasiPengemudi = [lat, lng];

                // Hapus pin pengemudi lama jika ada
                if (markerPengemudi) {
                    map.removeLayer(markerPengemudi);
                }

                // Tambahkan pin biru
                markerPengemudi = L.marker(lokasiPengemudi, {
                    icon: iconPengemudi
                }).addTo(map);
                markerPengemudi.bindPopup(
                    '<b>Lokasi Anda</b>'
                );

                // Urutkan stasiun berdasarkan jarak
                urutkanStasiunTerdekat(lat, lng);

                // Tampilkan pin stasiun
                tampilkanStasiun();

                // Fokuskan peta pada lokasi pengemudi dan stasiun
                const semuaTitik = [markerPengemudi];
                markerStasiun.forEach(marker => {
                    semuaTitik.push(marker);
                });
                const bounds = L.featureGroup(semuaTitik).getBounds();
                map.fitBounds(bounds, {
                    padding: [40, 40],
                    maxZoom: 15
                });
                if (mapInfo) {
                    mapInfo.innerHTML =
                        'Lokasi Anda berhasil ditemukan. Pin biru menunjukkan lokasi Anda dan pin merah menunjukkan stasiun charging.';
                }
            },
            function(error) {
                tampilkanStasiun();
                if (mapInfo) {
                    switch(error.code) {
                        case 1:
                            mapInfo.innerHTML =
                                'Izin lokasi ditolak. Aktifkan izin lokasi pada browser Anda.';
                            break;
                        case 2:
                            mapInfo.innerHTML =
                                'Lokasi tidak tersedia. Periksa GPS atau koneksi internet.';
                            break;
                        case 3:
                            mapInfo.innerHTML =
                                'Deteksi lokasi mengalami timeout. Coba muat ulang halaman.';
                            break;
                        default:
                            mapInfo.innerHTML =
                                'Lokasi pengemudi gagal dideteksi.';
                    }
                }

                // Peta tetap menampilkan stasiun
                if (markerStasiun.length > 0) {
                    const bounds = L.featureGroup(markerStasiun).getBounds();
                    map.fitBounds(bounds, {padding: [40, 40]});
                }
            },
            {
                enableHighAccuracy: true,
                timeout: 20000,
                maximumAge: 0
            }
        );
    }

    // Tampilkan stasiun terlebih dahulu
    tampilkanStasiun();

    // Jalankan deteksi lokasi
    deteksiLokasiPengemudi();

    // Ketika dropdown stasiun berubah
    if (dropdownStasiun) {
        dropdownStasiun.addEventListener('change', function() {
            pilihStasiun(this.value);
        });
    }
</script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

</body>
</html>
