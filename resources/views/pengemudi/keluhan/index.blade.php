<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Keluhan Pengemudi</title>
    @include('pengemudi.partials.phone-style')

    {{-- Leaflet Map --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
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

        .notice,.error-box{padding:14px 16px;margin-bottom:16px;border-radius:18px;font-size:13px;line-height:1.6}
        .notice{background:var(--green-soft);color:var(--green-dark)}
        .error-box{background:#ffe4df;color:#b42318}

        .btn-riwayat{display:block;margin-bottom:16px;padding:13px;border-radius:16px;text-align:center;font-size:14px;font-weight:700;color:var(--green-dark);background:#fff;border:1.5px solid var(--green)}
        .btn-riwayat:hover{background:var(--green-soft)}

        .form-card{background:#fff;border:1px solid var(--line);border-radius:20px;padding:16px;box-shadow:0 4px 14px rgba(22,39,72,.05)}
        .form-group{margin-bottom:16px}
        .form-group:last-child{margin-bottom:0}
        .form-group label{display:block;margin-bottom:8px;font-size:13px;font-weight:700}
        .form-group select,.form-group textarea{width:100%;padding:12px 14px;border:1px solid var(--line);border-radius:14px;background:#fff;font:inherit;font-size:14px;color:inherit}
        .form-group select:focus,.form-group textarea:focus{outline:none;border-color:var(--green)}
        .form-group select:disabled{background:#f3f6f4;color:var(--muted)}
        .form-group textarea{resize:vertical;min-height:120px}
        .alert-error{color:#b42318;font-size:12.5px;margin-top:6px}
        .hint{margin-top:6px;font-size:12px;color:var(--muted)}

        #map{position:relative;z-index:0;isolation:isolate;height:260px;width:100%;border-radius:18px;overflow:hidden;border:1px solid var(--line)}
        .leaflet-container{z-index:0;font:inherit}
        .map-info{margin-top:10px;padding:10px 12px;background:var(--green-soft);border-radius:14px;color:var(--green-dark);font-size:12.5px;line-height:1.5}

        .btn-mulai{width:100%;margin-top:16px;padding:14px;border:0;border-radius:16px;font:inherit;font-size:15px;font-weight:700;color:#fff;cursor:pointer;background:linear-gradient(135deg,var(--green),var(--green-deep));box-shadow:0 10px 22px rgba(61,158,113,.3)}
        .btn-mulai:hover{filter:brightness(1.06)}
    </style>
</head>
<body class="in-phone">
<div class="phone">
    <div class="screen">

        {{-- HEADER --}}
        <div class="hero">
            <div class="hero-top">
                <div class="top-row">
                    <a href="{{ route('pengemudi.dashboard') }}" class="back-btn" title="Kembali" aria-label="Kembali">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                    </a>
                    <div>
                        <small>Sistem Manajemen Charging EV</small>
                        <h1>Form Keluhan 📩</h1>
                    </div>
                </div>
            </div>
            <p class="sub">Silakan sampaikan kendala yang terjadi pada stasiun charging.</p>
        </div>

        <div class="body">

            @if(session('success'))
                <div class="notice">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="error-box">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            {{-- Tombol ke Riwayat Keluhan --}}
            <a href="{{ route('pengemudi.riwayat.index') }}#keluhan" class="btn-riwayat">
                📋 Lihat Riwayat Keluhan
            </a>

            <form action="{{ route('pengemudi.keluhan.store') }}" method="POST">
                @csrf
                <div class="form-card">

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
                        <div id="map"></div>
                        <div class="map-info" id="mapInfo">
                            Pilih stasiun terlebih dahulu untuk melihat lokasinya pada peta.
                        </div>
                    </div>

                    {{-- Pilih Charger --}}
                    <div class="form-group">
                        <label for="id_charger">Jenis Charger</label>
                        <select name="id_charger" id="id_charger" required disabled>
                            <option value="">-- Pilih Jenis Charger --</option>
                        </select>
                        <div class="hint" id="infoCharger">Pilih stasiun terlebih dahulu.</div>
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
                </div>

                <button type="submit" class="btn-mulai">Kirim Keluhan</button>
            </form>

        </div>
    </div>

    @include('pengemudi.partials.bottom-nav')
</div>

{{-- Leaflet JS (harus dimuat sebelum script di bawah) --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const stations = @json($stations);
    const chargers = @json($chargers);
    const chargerLama = @json(old('id_charger'));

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
        if (isNaN(lat) || isNaN(lng)) return;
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

    function kapital(teks) {
        teks = String(teks ?? '');
        return teks.charAt(0).toUpperCase() + teks.slice(1);
    }

    // Mengisi dropdown charger berdasarkan stasiun
    function filterCharger() {
        const dropdownCharger = document.getElementById('id_charger');
        const info = document.getElementById('infoCharger');
        if (!dropdownCharger || !dropdownStasiun) return;
        const idStasiun = dropdownStasiun.value;
        const pilihanSebelumnya = dropdownCharger.value || chargerLama;

        // Mengosongkan pilihan charger sebelumnya
        dropdownCharger.innerHTML =
            '<option value="">-- Pilih Jenis Charger --</option>';

        // Jika stasiun belum dipilih
        if (!idStasiun) {
            dropdownCharger.disabled = true;
            info.textContent = 'Pilih stasiun terlebih dahulu.';
            return;
        }

        // Mengambil charger sesuai stasiun
        const chargerSesuai = chargers.filter(charger =>
            String(charger.id_station) === String(idStasiun)
        );

        // Jika stasiun belum punya charger terdaftar
        if (chargerSesuai.length === 0) {
            dropdownCharger.innerHTML =
                '<option value="">-- Belum ada charger di stasiun ini --</option>';
            dropdownCharger.disabled = true;
            info.textContent = 'Stasiun ini belum memiliki charger terdaftar.';
            return;
        }

        // Menampilkan semua charger beserta statusnya
        chargerSesuai.forEach(charger => {
            const option = document.createElement('option');
            option.value = charger.id_charger;

            const konektor = charger.nm_konektor || 'Konektor tidak diketahui';
            const jenis = charger.jenis_charging ? charger.jenis_charging + ', ' : '';
            const daya = charger.daya_maks ? charger.daya_maks + ' kW' : '-';

            option.textContent =
                charger.kd_charger + ' - ' + konektor +
                ' (' + jenis + daya + ') • ' + kapital(charger.status);

            dropdownCharger.appendChild(option);
        });

        // Mempertahankan pilihan sebelumnya (mis. setelah error validasi)
        if (pilihanSebelumnya &&
            chargerSesuai.some(c => String(c.id_charger) === String(pilihanSebelumnya))) {
            dropdownCharger.value = pilihanSebelumnya;
        }

        // Mengaktifkan dropdown charger
        dropdownCharger.disabled = false;
        info.textContent = chargerSesuai.length + ' charger terdaftar di stasiun ini.';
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
            function (posisi) {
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
                markerPengemudi.bindPopup('<b>Lokasi Anda</b>');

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
            function (error) {
                tampilkanStasiun();
                if (mapInfo) {
                    switch (error.code) {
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
                    map.fitBounds(bounds, { padding: [40, 40] });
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

    // Isi dropdown charger kalau stasiun sudah terpilih (mis. setelah error validasi)
    filterCharger();

    // Jalankan deteksi lokasi
    deteksiLokasiPengemudi();
</script>
</body>
</html>