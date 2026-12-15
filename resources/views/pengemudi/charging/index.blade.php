<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Charging Kendaraan</title>
    @include('pengemudi.partials.phone-style')
    <style>
        .phone *{box-sizing:border-box}
        .phone .hero{height:auto !important;min-height:0 !important;padding-bottom:22px !important}
        .phone .body{margin-top:0 !important;padding-top:16px !important}
        .hero .sub{margin:8px 0 0;font-size:12.5px;line-height:1.5;opacity:.92}

        .phone h2{margin:20px 0 10px;font-size:16px}
        .phone h3{margin:0 0 10px;font-size:15px}
        .phone p{font-size:13px;line-height:1.5}
        .card h2:first-child{margin-top:0}
        .info{color:var(--muted)}
        .section{margin-bottom:16px}

        .notice,.error,.empty{padding:14px 16px;margin-bottom:16px;border-radius:18px;font-size:13px;line-height:1.6}
        .notice{background:var(--green-soft);color:var(--green-dark)}
        .error{background:#ffe4df;color:#b42318}
        .error ul{margin:6px 0 0;padding-left:18px}
        .empty{background:#fff;border:1px solid var(--line);color:var(--muted)}

        .badge{display:inline-block;padding:4px 10px;border-radius:8px;font-size:11px;font-weight:700;background:#dcfce7;color:#15803d}
        .price{font-size:22px;font-weight:800;color:var(--green-dark)}

        .field{margin-bottom:14px}
        .field label{display:block;margin-bottom:8px;font-size:13px;font-weight:700}
        .field input,.field select{width:100%;padding:12px 14px;border:1px solid var(--line);border-radius:14px;background:#fff;font:inherit;font-size:14px;color:inherit}
        .field input:focus,.field select:focus{outline:none;border-color:var(--green)}

        /* Pilihan kendaraan, stasiun, dan charger */
        .pilihan-container{display:grid;grid-template-columns:minmax(0,1fr);gap:12px;margin-bottom:16px}
        .pilihan-card{background:#fff;border:2px solid var(--line);border-radius:20px;padding:14px 16px;cursor:pointer;transition:.2s;box-shadow:0 4px 14px rgba(22,39,72,.05)}
        .pilihan-card:hover{border-color:var(--green);transform:translateY(-2px)}
        .pilihan-card.terpilih{border-color:var(--green);background:var(--green-soft)}
        .pilihan-card p{margin:3px 0;font-size:12.5px;color:var(--muted)}
        .pilihan-card p strong{color:var(--green-dark)}

        /* Estimasi */
        .estimasi-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;margin-top:12px}
        .estimasi-item{min-width:0;background:var(--green-soft);border-radius:14px;padding:10px 8px}
        .estimasi-label{color:var(--muted);font-size:11px;margin-bottom:5px}
        .estimasi-value{font-weight:800;color:var(--green-dark);font-size:13.5px;overflow-wrap:anywhere}

        /* Tombol */
        .btn-mulai,.btn-akhiri{width:100%;padding:14px;border:0;border-radius:16px;font:inherit;font-size:15px;font-weight:700;color:#fff;cursor:pointer}
        .btn-mulai{background:linear-gradient(135deg,var(--green),var(--green-deep));box-shadow:0 10px 22px rgba(61,158,113,.3)}
        .btn-mulai:disabled{background:#999;cursor:not-allowed}
        .btn-akhiri{background:#dc2626}
        .btn-akhiri:hover{background:#b91c1c}
        .btn-akhiri.selesai{background:var(--green-dark) !important}

        /* Indikator lingkaran energi */
        .energy-container{display:flex;justify-content:center;padding:22px 10px}
        .energy-ring{--progress:0%;width:200px;height:200px;border-radius:50%;padding:12px;position:relative;display:flex;align-items:center;justify-content:center;background:conic-gradient(from -90deg,var(--green) var(--progress),var(--green-soft) var(--progress));box-shadow:0 10px 28px rgba(61,158,113,.3);animation:energyPulse 2s ease-in-out infinite}
        .energy-ring::before{content:"";position:absolute;inset:-9px;border-radius:50%;border:2px dashed var(--green);opacity:.6;animation:energyRotate 8s linear infinite}
        .energy-ring::after{content:"";position:absolute;top:-5px;left:50%;width:12px;height:12px;border-radius:50%;background:#fff;box-shadow:0 0 8px var(--green),0 0 18px var(--green);transform:translateX(-50%)}
        .energy-inner{width:100%;height:100%;border-radius:50%;background:var(--green-deep);color:#fff;display:flex;flex-direction:column;align-items:center;justify-content:center;position:relative;z-index:1}
        .energy-percent{font-size:38px;font-weight:800}
        .energy-label{font-size:11px;letter-spacing:2px;margin-top:4px;opacity:.85}
        .energy-bolt{font-size:24px;margin-top:6px;animation:boltGlow 1s ease-in-out infinite alternate}

        @keyframes energyRotate{from{transform:rotate(0deg)}to{transform:rotate(360deg)}}
        @keyframes energyPulse{0%,100%{filter:brightness(1)}50%{filter:brightness(1.12)}}
        @keyframes boltGlow{from{opacity:.6}to{opacity:1}}
    </style>
</head>
<body class="in-phone">
<div class="phone">
    <div class="screen">

        {{-- Header --}}
        <div class="hero">
            <div class="hero-top">
                <div>
                    <small>Sistem Manajemen Charging EV</small>
                    <h1>Charging Kendaraan ⚡</h1>
                </div>
            </div>
            @if ($sesiAktif)
                <p class="sub">Pantau proses pengisian daya kendaraan Anda.</p>
            @else
                <p class="sub">Pilih kendaraan, stasiun terdekat, lalu konektor charger.</p>
            @endif
        </div>

        <div class="body">

            {{-- Notifikasi Berhasil --}}
            @if (session('success'))
                <div class="notice">{{ session('success') }}</div>
            @endif

            {{-- Rincian Biaya Charging --}}
            @if (session('receipt'))
                @php
                    $receipt = session('receipt');
                @endphp
                <div class="card section">
                    <h2>Rincian Charging ⚡</h2>
                    <p>Nomor Sesi: <strong>{{ $receipt['id_sesi'] }}</strong></p>
                    <p>Energi Digunakan: <strong>{{ number_format($receipt['energi'], 2, ',', '.') }} kWh</strong></p>
                    <p>Tarif Listrik: <strong>Rp{{ number_format($receipt['tarif'], 0, ',', '.') }}/kWh</strong></p>
                    <p>Durasi Charging: <strong>{{ $receipt['durasi'] }} menit</strong></p>
                    <hr>
                    <h3>Total Biaya</h3>
                    <div class="price">Rp{{ number_format($receipt['total_bayar'], 0, ',', '.') }}</div>
                    <p class="info">Biaya dihitung berdasarkan energi yang digunakan dikalikan tarif listrik per kWh.</p>
                    <p class="info" style="margin-top:10px">Status dan detail sesi ini dapat dilihat di menu <strong>Riwayat</strong>.</p>
                    <a href="{{ route('pengemudi.riwayat.index') }}" class="btn-mulai"
                       style="display:block;text-align:center;margin-top:12px;text-decoration:none">
                        🕘 Lihat Riwayat Sesi
                    </a>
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
                    <p>Nomor Sesi: <strong>{{ $sesiMenungguMulai->id_sesi }}</strong></p>
                    <p>Energi Target: <strong>{{ number_format($sesiMenungguMulai->energi_pakai, 2, ',', '.') }} kWh</strong></p>
                    <p>Total Pembayaran: <strong>Rp {{ number_format($sesiMenungguMulai->jumlah, 0, ',', '.') }}</strong></p>
                    <p class="info">Pembayaran telah berhasil. Tekan tombol di bawah untuk memulai charging.</p>
                    <form action="{{ route('pengemudi.charging.mulai-aktif') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id_sesi" value="{{ $sesiMenungguMulai->id_sesi }}">
                        <button type="submit" class="btn-mulai"
                                onclick="return confirm('Apakah Anda yakin ingin memulai charging?')">
                            ⚡ Mulai Charging
                        </button>
                    </form>
                </div>
            @endif

            {{-- Sesi Charging Aktif --}}
            @if ($sesiAktif)
                <div class="section card" id="chargingAktif" data-target="{{ $sesiAktif->energi_pakai }}">
                    <h3>Charging Sedang Berlangsung ⚡</h3>
                    <p>Nomor Sesi: <strong>{{ $sesiAktif->id_sesi }}</strong></p>
                    <p>Status: <span class="badge" id="statusCharging">{{ ucfirst($sesiAktif->status) }}</span></p>
                    <h3>Progres Pengisian Energi ⚡</h3>
                    <div class="energy-container">
                        <div class="energy-ring" id="energyRing" style="--progress: 0%;">
                            <div class="energy-inner">
                                <div class="energy-percent" id="persentaseCharging">0%</div>
                                <div class="energy-label">CHARGING</div>
                                <div class="energy-bolt">⚡</div>
                            </div>
                        </div>
                    </div>
                    <p style="text-align:center;">
                        Energi Terisi:
                        <strong id="energiTerisi">0.00 kWh</strong>
                        / {{ number_format($sesiAktif->energi_pakai, 2) }} kWh
                    </p>
                    <p class="info" style="text-align:center;">Progres pengisian ini merupakan simulasi.</p>
                </div>

                {{-- Form Akhiri Charging --}}
                <form action="{{ route('pengemudi.charging.end') }}" method="POST" class="section" id="formAkhiriCharging">
                    @csrf
                    <input type="hidden" name="energi_terisi" id="inputEnergiTerisi" value="0">
                    <button type="submit" class="btn-akhiri"
                            onclick="return confirm('Apakah Anda yakin ingin mengakhiri charging?')">
                        Selesai Charging
                    </button>
                </form>
            @endif

            {{-- Form Mulai Charging --}}
            @if (!$sesiAktif && !$sesiMenungguMulai && $kendaraans->count() > 0)
                <form action="{{ route('pengemudi.charging.start') }}" method="POST" id="formCharging">
                    @csrf
                    <input type="hidden" name="id_kendaraan" id="id_kendaraan"
                           value="{{ old('id_kendaraan', $sesiMenungguBayar->id_kendaraan ?? '') }}">
                    <input type="hidden" name="id_charger" id="id_charger"
                           value="{{ old('id_charger', $sesiMenungguBayar->id_charger ?? '') }}">

                    {{-- 1. Pilih Kendaraan --}}
                    <h2>1. Pilih Kendaraan 🚗</h2>
                    @php
                        $konektorMilik = \Illuminate\Support\Facades\DB::table('kendaraan_konektor')
                            ->whereIn('id_kendaraan', $kendaraans->pluck('id_kendaraan'))
                            ->get()
                            ->groupBy('id_kendaraan');
                    @endphp
                    <div class="pilihan-container">
                        @foreach ($kendaraans as $kendaraan)
                            <div class="pilihan-card kendaraan"
                                 data-id="{{ $kendaraan->id_kendaraan }}"
                                 data-kapasitas="{{ $kendaraan->kapasitas_baterai }}"
                                 data-konektor="{{ $konektorMilik->get($kendaraan->id_kendaraan, collect())->pluck('id_konektor')->implode(',') }}"
                                 onclick="pilihKendaraan(this, '{{ $kendaraan->id_kendaraan }}')">
                                <h3>{{ $kendaraan->merk }} {{ $kendaraan->model }}</h3>
                                <p>Nomor Polisi: {{ $kendaraan->no_plat }}</p>
                                <p>Kapasitas Baterai: {{ $kendaraan->kapasitas_baterai }} kWh</p>
                            </div>
                        @endforeach
                    </div>

                    {{-- 2. Pilih Stasiun (dibuat oleh JavaScript) --}}
                    <h2>2. Pilih Stasiun 📍</h2>
                    <p class="info" id="infoLokasi"></p>
                    <div class="pilihan-container" id="daftarStasiun"></div>
                    <div class="empty" id="stasiunKosong">Pilih kendaraan terlebih dahulu.</div>

                    {{-- 3. Pilih Konektor / Charger di stasiun terpilih --}}
                    @php
                        $dataCharger = \App\Models\Charger::with('station')
                            ->whereIn('id_charger', $chargers->pluck('id_charger'))
                            ->get()
                            ->keyBy('id_charger');
                    @endphp
                    <div id="seksiCharger" style="display:none">
                        <h2>3. Pilih Konektor ⚡</h2>
                        <div class="pilihan-container" id="daftarCharger">
                            @foreach ($chargers as $charger)
                                @php
                                    $info = $dataCharger->get($charger->id_charger);
                                    $stasiun = $info?->station;
                                    $bisaDipakai = $info && $stasiun
                                        && $info->status === 'tersedia'
                                        && strtolower($stasiun->status) === 'aktif';
                                @endphp
                                @if ($bisaDipakai && $charger->tarif && !$charger->sedang_digunakan)
                                    <div class="pilihan-card charger"
                                         data-id="{{ $charger->id_charger }}"
                                         data-konektor="{{ $charger->id_konektor }}"
                                         data-tarif="{{ $charger->tarif->harga_per_kwh }}"
                                         data-daya="{{ $charger->daya_maks }}"
                                         data-stasiun="{{ $stasiun->id_station }}"
                                         data-nama-st="{{ $charger->nama_st }}"
                                         data-lat="{{ $stasiun->latitude }}"
                                         data-lng="{{ $stasiun->longitude }}"
                                         style="display:none"
                                         onclick="pilihCharger(this, '{{ $charger->id_charger }}')">
                                        <h3>{{ $charger->kd_charger }}</h3>
                                        <p>Tipe Konektor: <strong>{{ $charger->nm_konektor ?? '-' }}</strong></p>
                                        <p>Jenis Charging: {{ $charger->jenis_charging }}</p>
                                        <p>Daya: {{ $charger->daya_maks }} kW</p>
                                        <p>Tarif: Rp{{ number_format($charger->tarif->harga_per_kwh, 0, ',', '.') }}/kWh</p>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    {{-- 4. Target energi dan estimasi --}}
                    <div class="section card">
                        <h2>4. Target Energi 🔋</h2>
                        <div class="field">
                            <label for="energi_pakai">Energi yang Ingin Diisi (kWh)</label>
                            <input type="number" name="energi_pakai" id="energi_pakai"
                                   step="0.01" min="0.01" placeholder="Contoh: 20"
                                   value="{{ old('energi_pakai', $sesiMenungguBayar->energi_pakai ?? '') }}" required>
                            <p class="info" id="infoMaksEnergi">Pilih kendaraan terlebih dahulu. Jumlah kWh tidak boleh melebihi kapasitas baterai.</p>
                        </div>
                        <div class="estimasi-grid">
                            <div class="estimasi-item">
                                <div class="estimasi-label">Energi</div>
                                <div class="estimasi-value" id="targetEnergi">0 kWh</div>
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
                        <p class="info">Waktu dan harga merupakan perkiraan; biaya akhir mengikuti energi aktual.</p>
                        <p class="info">Tarif: <strong id="tarifPerKwh">-</strong></p>
                    </div>

                    <button type="submit" class="btn-mulai">Bayar</button>
                </form>
            @endif

        </div>
    </div>

    @include('pengemudi.partials.bottom-nav')
</div>

<script>
    // ---------- State ----------
    const MAKS_STASIUN = 5;
    let kendaraanDipilih = false;
    let chargerDipilih = false;
    let stasiunDipilih = null;
    let stasiunPulih = null;      // stasiun dari tagihan yang belum dibayar
    let tarifDipilih = 0;
    let dayaDipilih = 0;
    let posisiSaya = null;
    let lokasiSelesai = false;

    const inputEnergi = document.getElementById('energi_pakai');
    const tarifPerKwh = document.getElementById('tarifPerKwh');
    const estimasiBiaya = document.getElementById('estimasiBiaya');

    function semuaCharger() {
        return Array.from(document.querySelectorAll('#daftarCharger .pilihan-card.charger'));
    }

    function konektorKendaraan() {
        const kartu = document.querySelector('.pilihan-card.kendaraan.terpilih');
        return kartu && kartu.dataset.konektor ? kartu.dataset.konektor.split(',') : [];
    }

    // Jarak dalam km (rumus haversine)
    function hitungJarak(lat, lng) {
        lat = parseFloat(lat);
        lng = parseFloat(lng);
        if (!posisiSaya || isNaN(lat) || isNaN(lng)) return Infinity;
        const rad = d => d * Math.PI / 180;
        const a = Math.sin(rad(lat - posisiSaya.lat) / 2) ** 2 +
            Math.cos(rad(posisiSaya.lat)) * Math.cos(rad(lat)) *
            Math.sin(rad(lng - posisiSaya.lng) / 2) ** 2;
        return 12742 * Math.asin(Math.sqrt(a));
    }

    function pesanStasiun(teks) {
        const el = document.getElementById('stasiunKosong');
        el.textContent = teks;
        el.style.display = teks ? 'block' : 'none';
    }

    // Reset pilihan charger (tarif, daya, id)
    function resetCharger() {
        document.querySelectorAll('.pilihan-card.charger.terpilih')
            .forEach(c => c.classList.remove('terpilih'));
        document.getElementById('id_charger').value = '';
        chargerDipilih = false;
        tarifDipilih = 0;
        dayaDipilih = 0;
        tarifPerKwh.textContent = '-';
        hitungEstimasi();
    }

    // ---------- 1. Pilih kendaraan ----------
    function pilihKendaraan(element, id) {
        document.querySelectorAll('.pilihan-card.kendaraan')
            .forEach(card => card.classList.remove('terpilih'));
        element.classList.add('terpilih');
        document.getElementById('id_kendaraan').value = id;
        kendaraanDipilih = true;
        perbaruiBatasEnergi();

        // Ganti kendaraan = pilihan stasiun dan charger diulang
        stasiunDipilih = null;
        resetCharger();
        tampilkanStasiun();
    }

    // ---------- 2. Tampilkan maksimal 5 stasiun terdekat yang cocok ----------
    function tampilkanStasiun() {
        const daftar = document.getElementById('daftarStasiun');
        daftar.innerHTML = '';
        document.getElementById('seksiCharger').style.display = 'none';
        semuaCharger().forEach(c => c.style.display = 'none');

        if (!kendaraanDipilih) return pesanStasiun('Pilih kendaraan terlebih dahulu.');
        if (!lokasiSelesai) return pesanStasiun('Mencari lokasi kamu...');

        const didukung = konektorKendaraan();
        if (!didukung.length) {
            return pesanStasiun('Tipe konektor kendaraan ini belum diatur. Atur lewat menu Edit Kendaraan.');
        }

        // Kelompokkan charger yang cocok per stasiun
        const grup = {};
        semuaCharger()
            .filter(c => didukung.includes(c.dataset.konektor))
            .forEach(c => {
                const id = c.dataset.stasiun;
                if (!grup[id]) {
                    grup[id] = {
                        id: id,
                        nama: c.dataset.namaSt || ('Stasiun ' + id),
                        jarak: hitungJarak(c.dataset.lat, c.dataset.lng),
                        jumlah: 0
                    };
                }
                grup[id].jumlah++;
            });

        const urut = Object.values(grup)
            .sort((a, b) => a.jarak === b.jarak ? 0 : a.jarak - b.jarak);
        let tampil = urut.slice(0, MAKS_STASIUN);

        // Stasiun dari tagihan lama tetap ditampilkan walau di luar 5 terdekat
        if (stasiunPulih && grup[stasiunPulih] && !tampil.some(s => s.id === stasiunPulih)) {
            tampil.push(grup[stasiunPulih]);
        }

        if (!tampil.length) {
            return pesanStasiun('Tidak ada stasiun tersedia dengan konektor yang cocok untuk kendaraan ini.');
        }
        pesanStasiun('');

        tampil.forEach(s => {
            const kartu = document.createElement('div');
            kartu.className = 'pilihan-card stasiun';
            kartu.dataset.id = s.id;

            const judul = document.createElement('h3');
            judul.textContent = s.nama;
            const jarak = document.createElement('p');
            jarak.textContent = s.jarak === Infinity ? 'Jarak belum diketahui' : '📍 ' + s.jarak.toFixed(1) + ' km';
            const jumlah = document.createElement('p');
            jumlah.textContent = s.jumlah + ' konektor cocok tersedia';

            kartu.append(judul, jarak, jumlah);
            kartu.addEventListener('click', () => pilihStasiun(s.id));
            daftar.appendChild(kartu);

            if (s.id === stasiunDipilih) kartu.classList.add('terpilih');
        });
    }

    // ---------- 3. Pilih stasiun, tampilkan konektor miliknya ----------
    function pilihStasiun(id) {
        if (stasiunDipilih !== id) resetCharger();
        stasiunDipilih = id;

        document.querySelectorAll('#daftarStasiun .pilihan-card.stasiun').forEach(k => {
            k.classList.toggle('terpilih', k.dataset.id === id);
        });

        const didukung = konektorKendaraan();
        let ada = 0;
        semuaCharger().forEach(c => {
            const tampil = c.dataset.stasiun === id && didukung.includes(c.dataset.konektor);
            c.style.display = tampil ? '' : 'none';
            if (tampil) ada++;
        });
        document.getElementById('seksiCharger').style.display = ada ? 'block' : 'none';
    }

    // ---------- Pilih charger ----------
    function pilihCharger(element, id) {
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
        tarifPerKwh.textContent = 'Rp' + tarifDipilih.toLocaleString('id-ID') + '/kWh';
        hitungEstimasi();
    }

    // ---------- Lokasi ----------
    function cariLokasi() {
        if (!document.getElementById('daftarStasiun')) return;
        const info = document.getElementById('infoLokasi');

        function selesai(posisi) {
            posisiSaya = posisi;
            lokasiSelesai = true;
            info.textContent = posisi
                ? 'Menampilkan maksimal 5 stasiun terdekat dari lokasimu.'
                : 'Lokasi tidak tersedia. Menampilkan maksimal 5 stasiun, belum tentu yang terdekat.';
            tampilkanStasiun();
            pulihChargerLama();
        }

        if (!navigator.geolocation) return selesai(null);

        const cadangan = setTimeout(() => selesai(null), 10000);
        navigator.geolocation.getCurrentPosition(
            hasil => {
                clearTimeout(cadangan);
                selesai({ lat: hasil.coords.latitude, lng: hasil.coords.longitude });
            },
            () => {
                clearTimeout(cadangan);
                selesai(null);
            },
            { timeout: 8000 }
        );
    }

    // Pulihkan charger lama (kembali dari pembayaran)
    function pulihChargerLama() {
        const idCharger = document.getElementById('id_charger')?.value;
        if (!idCharger || !kendaraanDipilih) return;
        const kartu = document.querySelector(`#daftarCharger .pilihan-card.charger[data-id="${idCharger}"]`);
        if (!kartu) return;
        pilihStasiun(kartu.dataset.stasiun);
        pilihCharger(kartu, idCharger);
    }

    // ---------- Estimasi ----------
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
                const menit = Math.ceil((energi / dayaDipilih) * 60);
                const jam = Math.floor(menit / 60);
                const sisaMenit = menit % 60;
                waktuEl.textContent = jam > 0 ? `${jam} jam ${sisaMenit} mnt` : `${sisaMenit} mnt`;
            } else {
                waktuEl.textContent = '-';
            }
        }
    }
        // ---------- Batas kWh = kapasitas baterai kendaraan ----------
    function kapasitasDipilih() {
        const kartu = document.querySelector('.pilihan-card.kendaraan.terpilih');
        return kartu ? (parseFloat(kartu.dataset.kapasitas) || 0) : 0;
    }

    function validasiEnergi() {
        if (!inputEnergi) return true;
        const nilai = parseFloat(inputEnergi.value);
        const maks = kapasitasDipilih();
        let pesan = '';

        if (inputEnergi.value === '' || isNaN(nilai)) {
            pesan = 'Jumlah kWh wajib diisi.';
        } else if (nilai < 0.01) {
            pesan = 'Jumlah kWh minimal 0,01 kWh.';
        } else if (Math.abs(nilai * 100 - Math.round(nilai * 100)) > 1e-6) {
            pesan = 'Jumlah kWh maksimal 2 angka di belakang koma.';
        } else if (maks > 0 && nilai > maks) {
            pesan = 'Jumlah kWh melebihi kapasitas baterai kendaraan. Maksimal '
                + maks.toLocaleString('id-ID') + ' kWh.';
        }

        inputEnergi.setCustomValidity(pesan);
        return pesan === '';
    }

    function perbaruiBatasEnergi() {
        if (!inputEnergi) return;
        const maks = kapasitasDipilih();
        const info = document.getElementById('infoMaksEnergi');
        if (maks > 0) {
            inputEnergi.max = maks;
            if (info) info.textContent = 'Maksimal ' + maks.toLocaleString('id-ID')
                + ' kWh (kapasitas baterai kendaraan).';
        } else {
            inputEnergi.removeAttribute('max');
        }
        validasiEnergi();
    }

    if (inputEnergi) {
        inputEnergi.addEventListener('input', function () {
            validasiEnergi();
            hitungEstimasi();
        });
    }

    // ---------- Validasi form ----------
    const formCharging = document.getElementById('formCharging');
    if (formCharging) {
        formCharging.addEventListener('submit', function (e) {
            if (!kendaraanDipilih || !chargerDipilih) {
                e.preventDefault();
                alert('Silakan pilih kendaraan, stasiun, dan konektor terlebih dahulu!');
            }
        });
    }

    // ---------- Inisialisasi ----------
    document.addEventListener('DOMContentLoaded', function () {
        const idKendaraanAwal = document.getElementById('id_kendaraan')?.value;
        const idChargerAwal = document.getElementById('id_charger')?.value;

        if (idChargerAwal) {
            const kartuAwal = document.querySelector(`#daftarCharger .pilihan-card.charger[data-id="${idChargerAwal}"]`);
            if (kartuAwal) stasiunPulih = kartuAwal.dataset.stasiun;
        }

        if (idKendaraanAwal) {
            const kendaraanAwal = document.querySelector(`.pilihan-card.kendaraan[data-id="${idKendaraanAwal}"]`);
            if (kendaraanAwal) pilihKendaraan(kendaraanAwal, idKendaraanAwal);
        }

        // Kalau cuma punya 1 kendaraan, langsung dipilih
        const kartuKendaraan = document.querySelectorAll('.pilihan-card.kendaraan');
        if (!idKendaraanAwal && kartuKendaraan.length === 1) {
            pilihKendaraan(kartuKendaraan[0], kartuKendaraan[0].dataset.id);
        }

        hitungEstimasi();
        perbaruiBatasEnergi();
        cariLokasi();
    });

    // ---------- Simulasi progres charging ----------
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

        let durasiSimulasi;
        if (target <= 10) durasiSimulasi = 20;
        else if (target <= 20) durasiSimulasi = 30;
        else if (target <= 30) durasiSimulasi = 40;
        else if (target <= 40) durasiSimulasi = 50;
        else durasiSimulasi = 60;

        const intervalUpdate = 200;
        const totalWaktu = durasiSimulasi * 1000;
        let waktuBerjalan = 0;
        const interval = setInterval(function () {
            waktuBerjalan += intervalUpdate;
            let progres = Math.min((waktuBerjalan / totalWaktu) * 100, 100);
            const energi = target * progres / 100;
            energyRing.style.setProperty('--progress', progres + '%');
            persentase.textContent = Math.floor(progres) + '%';
            energiTerisi.textContent = energi.toFixed(2) + ' kWh';
            if (inputEnergiTerisi) inputEnergiTerisi.value = energi.toFixed(2);
            if (progres >= 100) {
                clearInterval(interval);
                status.textContent = 'Charging Selesai ✓';
                status.style.color = '#16a34a';
                if (tombolAkhiri) {
                    tombolAkhiri.classList.add('selesai');
                    tombolAkhiri.innerHTML = 'Charging Selesai ✓';
                }
            }
        }, intervalUpdate);
    });
</script>
</body>
</html>