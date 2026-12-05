<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Station Charging</title>
    @include('pengemudi.partials.phone-style')

    <!-- Leaflet Map -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        /* Sembunyikan tombol Profil di navigasi bawah (sama seperti dashboard) */
        .phone > :not(.screen) a[href*="profile"]{display:none !important}

        .phone *{box-sizing:border-box}
        .phone .hero{height:auto !important;min-height:0 !important;padding-bottom:22px !important}
        .phone .body{margin-top:0 !important;padding-top:16px !important}
        .hero .sub{margin:8px 0 0;font-size:12.5px;line-height:1.5;opacity:.92}

        .phone h2{margin:20px 0 10px;font-size:16px}
        .phone p{font-size:13px;line-height:1.5}
        .info{color:var(--muted);margin:0 0 12px}

        /* Header */
        .top-row{display:flex;align-items:center;gap:12px}
        .back-btn{width:40px;height:40px;border-radius:14px;background:rgba(255,255,255,.2);color:#fff;display:grid;place-items:center;flex-shrink:0}
        .back-btn:hover{background:rgba(255,255,255,.32)}
        .back-btn svg{width:20px;height:20px}

        /* Search + tombol lokasi */
        .cari-row{display:flex;gap:10px;margin-top:16px}
        .cari-input{flex:1;min-width:0;display:flex;align-items:center;gap:10px;height:48px;padding:0 14px;background:#fff;border-radius:16px;box-shadow:0 6px 16px rgba(22,39,72,.12)}
        .cari-input svg{width:20px;height:20px;flex-shrink:0;color:var(--muted)}
        .cari-input input{width:100%;border:0;outline:none;background:transparent;font:inherit;font-size:14px;color:inherit}
        .btn-lokasi{width:48px;height:48px;flex-shrink:0;border:1px solid rgba(255,255,255,.45);border-radius:16px;background:rgba(255,255,255,.2);color:#fff;display:grid;place-items:center;cursor:pointer;transition:.2s}
        .btn-lokasi svg{width:22px;height:22px}
        .btn-lokasi:hover{background:rgba(255,255,255,.32)}
        .btn-lokasi.aktif{background:#fff;color:var(--green-dark)}

        .info-lokasi{margin:0 0 12px;font-size:12.5px;color:var(--muted);line-height:1.5}
        .info-lokasi button{border:0;background:none;padding:0;font:inherit;font-weight:700;color:var(--green-dark);cursor:pointer;text-decoration:underline}

        /* Status pill */
        .status{display:inline-block;padding:4px 10px;border-radius:8px;font-size:11px;font-weight:700;text-transform:capitalize;white-space:nowrap}
        .aktif,.tersedia{background:#dcfce7;color:#15803d}
        .nonaktif{background:#fee2e2;color:#b91c1c}
        .maintenance{background:#fef3c7;color:#b45309}

        /* Kartu stasiun */
        .st-card{background:#fff;border:1px solid var(--line);border-radius:20px;padding:14px 16px;margin-bottom:12px;box-shadow:0 4px 14px rgba(22,39,72,.05);transition:.2s}
        .st-card.klik{cursor:pointer}
        .st-card.klik:hover{border-color:var(--green);transform:translateY(-2px)}
        .st-top{display:flex;align-items:flex-start;gap:12px}
        .st-ic{width:46px;height:46px;border-radius:14px;background:var(--green-soft);display:grid;place-items:center;font-size:22px;flex-shrink:0}
        .st-info{flex:1;min-width:0}
        .st-info strong{display:block;font-size:14px;margin-bottom:3px}
        .st-info span{display:block;font-size:12px;color:var(--muted);line-height:1.5}
        .chips{display:flex;flex-wrap:wrap;gap:8px;margin-top:12px}
        .chip{padding:6px 12px;border-radius:10px;background:var(--green-soft);color:var(--green-dark);font-size:11.5px;font-weight:600}
        .st-foot{display:flex;align-items:center;justify-content:space-between;margin-top:12px;padding-top:12px;border-top:1px solid var(--line);font-size:12.5px;font-weight:700;color:var(--green-dark)}
        .st-foot .go{font-size:20px}

        .empty{padding:18px 16px;margin-bottom:16px;border-radius:18px;background:#fff;border:1px solid var(--line);color:var(--muted);font-size:13px;text-align:center}

        /* Pagination */
        .pager{display:flex;justify-content:center;align-items:center;gap:6px;margin:16px 0 8px;flex-wrap:wrap}
        .pager button{min-width:38px;height:38px;padding:0 10px;border:1px solid var(--line);border-radius:12px;background:#fff;font:inherit;font-size:13px;font-weight:700;color:var(--green-dark);cursor:pointer}
        .pager button:hover:not(:disabled){border-color:var(--green)}
        .pager button.aktif{background:linear-gradient(135deg,var(--green),var(--green-deep));border-color:transparent;color:#fff}
        .pager button:disabled{opacity:.4;cursor:not-allowed}
        .info-halaman{text-align:center;font-size:12px;color:var(--muted);margin:0 0 8px}

        /* Detail stasiun */
        .kembali{display:inline-flex;align-items:center;gap:6px;margin-bottom:12px;padding:9px 14px;border:1px solid var(--line);border-radius:999px;background:#fff;font:inherit;font-size:13px;font-weight:700;color:var(--green-dark);cursor:pointer}
        .kembali:hover{border-color:var(--green)}
        .map{position:relative;z-index:0;isolation:isolate;height:260px;width:100%;border-radius:18px;overflow:hidden;border:1px solid var(--line)}
        .leaflet-container{z-index:0;font:inherit}

        /* Panel rute */
        .notice{padding:12px 16px;margin-bottom:12px;border-radius:16px;background:var(--green-soft);color:var(--green-dark);font-size:13px;line-height:1.6}
        .notice.gagal{background:#ffe4df;color:#b42318}
        .rute-card{border:1.5px solid var(--green);background:var(--green-soft);border-radius:20px;padding:16px}
        .rute-tujuan{font-size:12.5px;color:var(--muted)}
        .rute-durasi{margin:4px 0 2px;font-size:28px;font-weight:800;color:var(--green-dark)}
        .rute-meta{font-size:12.5px;color:var(--muted)}
        .rute-aksi{display:flex;gap:10px;margin-top:14px}
        .rute-aksi button{flex:1;padding:12px 10px;border-radius:14px;font:inherit;font-size:13.5px;font-weight:700;cursor:pointer}
        .btn-nav{border:0;color:#fff;background:linear-gradient(135deg,var(--green),var(--green-deep));box-shadow:0 8px 18px rgba(61,158,113,.28)}
        .btn-batal{border:1px solid var(--line);background:#fff;color:inherit}
        .nav-status{margin:10px 0 0;font-size:12.5px;color:var(--green-dark);font-weight:700}
        .langkah-list{margin-top:14px;max-height:340px;overflow-y:auto}
        .langkah{display:flex;align-items:flex-start;gap:12px;padding:12px 0;border-top:1px solid var(--line)}
        .langkah .ik{width:24px;text-align:center;font-size:18px;color:var(--green-dark);flex-shrink:0}
        .langkah .tx{flex:1;font-size:13px;line-height:1.5}
        .langkah .jr{font-size:12px;color:var(--muted);white-space:nowrap}
        .btn-ulang{margin-top:4px;padding:11px 16px;border:0;border-radius:14px;font:inherit;font-size:13px;font-weight:700;color:#fff;background:linear-gradient(135deg,var(--green),var(--green-deep));cursor:pointer}

        /* Kartu charger */
        .charger-grid{display:grid;grid-template-columns:minmax(0,1fr);gap:12px;margin-bottom:16px}
        .charger-card{background:#fff;border:2px solid var(--line);border-radius:20px;padding:14px 16px;cursor:pointer;transition:.2s;box-shadow:0 4px 14px rgba(22,39,72,.05)}
        .charger-card:hover,.charger-card:focus{outline:none;border-color:var(--green);transform:translateY(-2px)}
        .charger-card h4{margin:0 0 10px;font-size:15px}
        .charger-card p{margin:6px 0;font-size:12.5px;color:var(--muted)}
        .charger-card p strong{color:var(--green-dark)}
        .click-info{margin-top:10px;color:var(--green-dark);font-size:12.5px;font-weight:700}

        /* Modal detail charger */
        .modal{display:none;position:fixed;z-index:9999;inset:0;background:rgba(0,0,0,.55);justify-content:center;align-items:center;padding:15px}
        .modal-content{background:#fff;width:100%;max-width:400px;padding:22px;border-radius:22px;position:relative;animation:muncul .2s ease}
        @keyframes muncul{from{opacity:0;transform:translateY(15px)}to{opacity:1;transform:translateY(0)}}
        .close{position:absolute;right:18px;top:12px;font-size:25px;cursor:pointer;color:var(--muted)}
        .modal-content h3{margin:4px 0 16px;font-size:16px}
        .detail-row{display:flex;justify-content:space-between;gap:12px;padding:11px 0;border-bottom:1px solid var(--line);font-size:13px}
        .detail-row span:first-child{color:var(--muted)}
        .detail-row strong{text-align:right}
        .start-button{display:block;width:100%;padding:14px;margin-top:18px;border:0;border-radius:16px;text-align:center;font:inherit;font-size:15px;font-weight:700;color:#fff;cursor:pointer;background:linear-gradient(135deg,var(--green),var(--green-deep));box-shadow:0 10px 22px rgba(61,158,113,.3)}
        .start-button.disabled{background:#999;box-shadow:none;cursor:not-allowed;pointer-events:none}
    </style>
</head>
<body class="in-phone">
@php
    // Data stasiun dikirim ke JavaScript (satu stasiun = satu kelompok charger)
    $stasiunData = collect($stations)->map(function ($grup) {
        $grup = collect($grup);
        $s = $grup->first();
        return [
            'nama'     => $s->nama_st,
            'alamat'   => $s->alamat,
            'status'   => $s->status_station,
            'lat'      => $s->latitude,
            'lng'      => $s->longitude,
            'chargers' => $grup->filter(fn ($c) => $c->id_charger)->map(fn ($c) => [
                'kode'     => $c->kd_charger,
                'daya'     => $c->daya_maks,
                'konektor' => $c->nama_konektor ?? '-',
                'jenis'    => $c->jenis_charging ?? '-',
                'status'   => $c->status_charger,
            ])->values(),
        ];
    })->values();
@endphp

<div class="phone">
    <div class="screen">

        <!-- HEADER -->
        <div class="hero">
            <div class="hero-top">
                <div class="top-row">
                    <a href="{{ route('pengemudi.dashboard') }}" class="back-btn" title="Kembali ke Beranda" aria-label="Kembali ke Beranda">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                    </a>
                    <div>
                        <small>Sistem Manajemen Charging EV</small>
                        <h1>Station Charging 📍</h1>
                    </div>
                </div>
            </div>
            <p class="sub" id="subHero">Cari stasiun atau tekan tombol lokasi untuk melihat yang terdekat.</p>

            <div class="cari-row" id="barisCari">
                <label class="cari-input">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
                    <input type="search" id="inputCari" placeholder="Cari stasiun atau alamat" autocomplete="off">
                </label>
                <button type="button" class="btn-lokasi" id="btnLokasi" title="Lokasi saya" aria-label="Lokasi saya">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><circle cx="12" cy="12" r="8"/><path d="M12 1v3M12 20v3M1 12h3M20 12h3"/></svg>
                </button>
            </div>
        </div>

        <div class="body">

            <!-- DAFTAR STASIUN -->
            <div id="viewList">
                <p class="info-lokasi" id="infoLokasi"></p>
                <div id="daftarStasiun"></div>
                <div class="pager" id="pager"></div>
                <p class="info-halaman" id="infoHalaman"></p>
            </div>

            <!-- DETAIL STASIUN -->
            <div id="viewDetail" style="display:none">
                <button type="button" class="kembali" id="btnKembali">‹ Daftar stasiun</button>

                <div class="st-card">
                    <div class="st-top">
                        <div class="st-ic">⚡</div>
                        <div class="st-info">
                            <strong id="detailNamaStasiun">-</strong>
                            <span id="detailAlamatStasiun">-</span>
                        </div>
                        <span class="status" id="detailStatusStasiun">-</span>
                    </div>
                </div>

                <h2>📍 Lokasi Stasiun</h2>
                <div class="map" id="petaStasiun"></div>

                <h2>🧭 Rute ke Stasiun</h2>
                <div id="rutePanel"></div>

                <h2>⚡ Daftar Charger</h2>
                <div class="charger-grid" id="daftarCharger"></div>
            </div>

        </div>
    </div>

    <!-- POP-UP DETAIL CHARGER -->
    <div class="modal" id="detailModal" onclick="tutupJikaLuar(event)">
        <div class="modal-content">
            <span class="close" onclick="tutupDetail()">&times;</span>
            <h3>⚡ Detail Charger</h3>
            <div class="detail-row"><span>Kode Charger</span><strong id="detailKode">-</strong></div>
            <div class="detail-row"><span>Nama Stasiun</span><strong id="detailStation">-</strong></div>
            <div class="detail-row"><span>Daya Maksimal</span><strong id="detailDaya">-</strong></div>
            <div class="detail-row"><span>Jenis Konektor</span><strong id="detailKonektor">-</strong></div>
            <div class="detail-row"><span>Jenis Charging</span><strong id="detailJenis">-</strong></div>
            <div class="detail-row"><span>Status Charger</span><strong id="detailStatus">-</strong></div>
            <a href="{{ route('pengemudi.charging.index') }}" id="tombolCharging" class="start-button">
                Mulai Charging ⚡
            </a>
        </div>
    </div>

    <!-- NAVIGASI -->
    @include('pengemudi.partials.bottom-nav')
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // ================= Data & state =================
    const STASIUN = @json($stasiunData);
    const URL_CHARGING = "{{ route('pengemudi.charging.index') }}";
    const PER_HALAMAN = 5;
    const DEFAULT_LAT = -7.5562;   // sama seperti kode lama kalau koordinat kosong
    const DEFAULT_LNG = 110.8317;

    let posisiSaya = null;     // {lat, lng}
    let urutTerdekat = false;
    let kata = '';
    let halaman = 1;
    let stasiunAktif = null;
    let peta = null, lapisanStasiun = null, lapisanRute = null, penandaSaya = null;
    let tokenRute = 0;
    let idWatch = null;
    let btnNavAktif = null;

    STASIUN.forEach(function (s) {
        s.lat = parseFloat(s.lat);
        s.lng = parseFloat(s.lng);
        s.jarak = Infinity;
    });

    // ================= Helper =================
    function $(id) { return document.getElementById(id); }

    function el(tag, cls, teks) {
        const e = document.createElement(tag);
        if (cls) e.className = cls;
        if (teks !== undefined && teks !== null) e.textContent = teks;
        return e;
    }

    function kelasStatus(s) {
        return String(s || '').toLowerCase().replace(/\s+/g, '');
    }

    function punyaKoordinat(s) { return !isNaN(s.lat) && !isNaN(s.lng); }

    // Jarak garis lurus dalam km (haversine)
    function hitungJarak(lat1, lng1, lat2, lng2) {
        const rad = d => d * Math.PI / 180;
        const a = Math.sin(rad(lat2 - lat1) / 2) ** 2 +
            Math.cos(rad(lat1)) * Math.cos(rad(lat2)) * Math.sin(rad(lng2 - lng1) / 2) ** 2;
        return 12742 * Math.asin(Math.sqrt(a));
    }

    function formatMeter(m) {
        if (m < 1000) return Math.round(m) + ' m';
        return (m / 1000).toFixed(1).replace('.', ',') + ' km';
    }

    function formatDurasi(detik) {
        const menit = Math.max(1, Math.round(detik / 60));
        if (menit < 60) return menit + ' mnt';
        return Math.floor(menit / 60) + ' jam ' + (menit % 60) + ' mnt';
    }

    function formatJam(detikDariSekarang) {
        const t = new Date(Date.now() + detikDariSekarang * 1000);
        const p = n => String(n).padStart(2, '0');
        return p(t.getHours()) + ':' + p(t.getMinutes());
    }

    function warnaHijau() {
        const w = getComputedStyle(document.querySelector('.phone')).getPropertyValue('--green').trim();
        return w || '#3d9e71';
    }

    function scrollKeAtas() {
        const sc = document.querySelector('.screen');
        if (sc) sc.scrollTop = 0;
        window.scrollTo(0, 0);
    }

    function setPosisi(p) {
        posisiSaya = p;
        STASIUN.forEach(function (s) {
            s.jarak = punyaKoordinat(s) ? hitungJarak(p.lat, p.lng, s.lat, s.lng) : Infinity;
        });
    }

    function ambilPosisi() {
        return new Promise(function (resolve, reject) {
            if (!navigator.geolocation) return reject(new Error('Geolocation tidak didukung'));
            navigator.geolocation.getCurrentPosition(
                p => resolve({ lat: p.coords.latitude, lng: p.coords.longitude }),
                e => reject(e),
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
            );
        });
    }

    // ================= Daftar stasiun =================
    function daftarTersaring() {
        const q = kata.trim().toLowerCase();
        let hasil = STASIUN.filter(function (s) {
            if (!q) return true;
            const gabung = [s.nama, s.alamat].concat(
                s.chargers.map(c => (c.kode || '') + ' ' + (c.konektor || ''))
            ).join(' ').toLowerCase();
            return gabung.includes(q);
        });
        if (urutTerdekat) {
            hasil = hasil.slice().sort((a, b) => a.jarak === b.jarak ? 0 : a.jarak - b.jarak);
        }
        return hasil;
    }

    function renderDaftar() {
        const hasil = daftarTersaring();
        const total = hasil.length;
        const jmlHal = Math.max(1, Math.ceil(total / PER_HALAMAN));
        if (halaman > jmlHal) halaman = jmlHal;
        const mulai = (halaman - 1) * PER_HALAMAN;
        const tampil = hasil.slice(mulai, mulai + PER_HALAMAN);

        const wadah = $('daftarStasiun');
        wadah.replaceChildren();

        if (!tampil.length) {
            wadah.append(el('div', 'empty',
                STASIUN.length ? 'Stasiun tidak ditemukan.' : 'Belum ada data stasiun charging.'));
        }

        tampil.forEach(function (s) {
            const idx = STASIUN.indexOf(s);
            const kartu = el('div', 'st-card klik');
            kartu.setAttribute('role', 'button');
            kartu.tabIndex = 0;
            kartu.addEventListener('click', () => bukaStasiun(idx));
            kartu.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); bukaStasiun(idx); }
            });

            const atas = el('div', 'st-top');
            atas.append(el('div', 'st-ic', '⚡'));
            const info = el('div', 'st-info');
            info.append(el('strong', null, s.nama), el('span', null, '📍 ' + (s.alamat || '-')));
            atas.append(info, el('span', 'status ' + kelasStatus(s.status), s.status));
            kartu.append(atas);

            const chips = el('div', 'chips');
            if (s.jarak !== Infinity) chips.append(el('span', 'chip', '📍 ' + formatMeter(s.jarak * 1000)));
            chips.append(el('span', 'chip', s.chargers.length + ' charger'));
            Array.from(new Set(s.chargers.map(c => c.konektor).filter(k => k && k !== '-')))
                .forEach(k => chips.append(el('span', 'chip', k)));
            kartu.append(chips);

            const kaki = el('div', 'st-foot');
            kaki.append(el('span', null, 'Lihat rute dan charger'), el('span', 'go', '›'));
            kartu.append(kaki);

            wadah.append(kartu);
        });

        renderPager(jmlHal);
        $('infoHalaman').textContent = total
            ? 'Menampilkan ' + (mulai + 1) + '–' + (mulai + tampil.length) + ' dari ' + total + ' stasiun'
            : '';
    }

    function renderPager(jmlHal) {
        const pager = $('pager');
        pager.replaceChildren();
        if (jmlHal <= 1) return;

        function tombol(teks, tujuan, nonaktif, aktif) {
            const b = el('button', aktif ? 'aktif' : '', teks);
            b.type = 'button';
            b.disabled = !!nonaktif;
            b.addEventListener('click', function () {
                halaman = tujuan;
                renderDaftar();
                scrollKeAtas();
            });
            pager.append(b);
        }

        tombol('‹', halaman - 1, halaman === 1);
        const awal = Math.max(1, Math.min(halaman - 2, jmlHal - 4));
        const akhir = Math.min(jmlHal, awal + 4);
        for (let n = awal; n <= akhir; n++) tombol(String(n), n, false, n === halaman);
        tombol('›', halaman + 1, halaman === jmlHal);
    }

    function setInfoLokasi(teks, denganReset) {
        const p = $('infoLokasi');
        p.replaceChildren();
        if (!teks) return;
        p.append(document.createTextNode(teks + ' '));
        if (denganReset) {
            const b = el('button', null, 'Kembali ke urutan awal');
            b.type = 'button';
            b.addEventListener('click', function () {
                urutTerdekat = false;
                halaman = 1;
                $('btnLokasi').classList.remove('aktif');
                setInfoLokasi('');
                renderDaftar();
            });
            p.append(b);
        }
    }

    async function lokasiSaya() {
        const btn = $('btnLokasi');
        setInfoLokasi('Mencari lokasi kamu...');
        try {
            setPosisi(await ambilPosisi());
            urutTerdekat = true;
            halaman = 1;
            btn.classList.add('aktif');
            const adaJarak = STASIUN.some(s => s.jarak !== Infinity);
            setInfoLokasi(adaJarak
                ? 'Menampilkan stasiun terdekat dari lokasimu.'
                : 'Lokasi ditemukan, tapi koordinat stasiun belum diisi.', true);
        } catch (e) {
            setInfoLokasi('Lokasi tidak bisa diakses. Izinkan lokasi di browser (butuh HTTPS atau localhost).');
        }
        renderDaftar();
    }

    // ================= Detail stasiun =================
    function tampilView(detail) {
        $('viewList').style.display = detail ? 'none' : 'block';
        $('viewDetail').style.display = detail ? 'block' : 'none';
        $('barisCari').style.display = detail ? 'none' : 'flex';
        $('subHero').textContent = detail
            ? 'Rute dan daftar charger di stasiun ini.'
            : 'Cari stasiun atau tekan tombol lokasi untuk melihat yang terdekat.';
        scrollKeAtas();
    }

    function bukaStasiun(idx) {
        stasiunAktif = STASIUN[idx];
        const s = stasiunAktif;

        $('detailNamaStasiun').textContent = s.nama;
        $('detailAlamatStasiun').textContent = '📍 ' + (s.alamat || '-');
        const st = $('detailStatusStasiun');
        st.textContent = s.status;
        st.className = 'status ' + kelasStatus(s.status);

        const wadah = $('daftarCharger');
        wadah.replaceChildren();
        if (!s.chargers.length) wadah.append(el('div', 'empty', 'Belum ada charger di stasiun ini.'));
        s.chargers.forEach(c => wadah.append(kartuCharger(c, s.nama)));

        tampilView(true);
        siapkanPeta(s);
        hitungRute();
    }

    function kembaliKeDaftar() {
        hentikanNavigasi();
        tokenRute++;
        stasiunAktif = null;
        tampilView(false);
        renderDaftar();
    }

    function barisInfo(label, nilai) {
        const p = el('p');
        p.append(el('strong', null, label + ': '), document.createTextNode(nilai));
        return p;
    }

    function kartuCharger(c, namaStasiun) {
        const k = el('div', 'charger-card');
        k.setAttribute('role', 'button');
        k.tabIndex = 0;
        k.addEventListener('click', () => bukaDetail(c, namaStasiun));
        k.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); bukaDetail(c, namaStasiun); }
        });
        k.append(el('h4', null, '⚡ ' + c.kode));
        k.append(barisInfo('Daya Maksimal', c.daya + ' kW'));
        k.append(barisInfo('Konektor', c.konektor));
        k.append(barisInfo('Jenis Charging', c.jenis));
        const p = el('p');
        p.append(el('strong', null, 'Status Charger: '), el('span', 'status ' + kelasStatus(c.status), c.status));
        k.append(p);
        k.append(el('div', 'click-info', 'Lihat Detail →'));
        return k;
    }

    // ================= Peta =================
    function siapkanPeta(s) {
        const lat = isNaN(s.lat) ? DEFAULT_LAT : s.lat;
        const lng = isNaN(s.lng) ? DEFAULT_LNG : s.lng;

        if (!peta) {
            peta = L.map('petaStasiun');
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(peta);
            lapisanStasiun = L.layerGroup().addTo(peta);
            lapisanRute = L.layerGroup().addTo(peta);
        }
        lapisanStasiun.clearLayers();
        lapisanRute.clearLayers();
        penandaSaya = null;

        peta.setView([lat, lng], 16);

        const popup = el('div');
        popup.append(el('b', null, s.nama), document.createElement('br'), document.createTextNode(s.alamat || ''));
        L.marker([lat, lng]).addTo(lapisanStasiun).bindPopup(popup).openPopup();

        setTimeout(() => peta.invalidateSize(), 80);
    }

    // ================= Rute =================
    function panelReset() { const p = $('rutePanel'); p.replaceChildren(); return p; }

    function panelGagal(pesan) {
        const p = panelReset();
        p.append(el('div', 'notice gagal', pesan));
        const b = el('button', 'btn-ulang', 'Coba lagi');
        b.type = 'button';
        b.addEventListener('click', hitungRute);
        p.append(b);
    }

    async function hitungRute() {
        const s = stasiunAktif;
        if (!s) return;
        hentikanNavigasi();
        const token = ++tokenRute;

        if (!punyaKoordinat(s)) {
            const p = panelReset();
            p.append(el('div', 'notice gagal', 'Koordinat stasiun belum diisi, rute tidak bisa dihitung.'));
            return;
        }

        panelReset().append(el('div', 'notice', 'Mencari lokasi dan rute...'));

        if (!posisiSaya) {
            try {
                setPosisi(await ambilPosisi());
            } catch (e) {
                if (token === tokenRute) {
                    panelGagal('Lokasi tidak bisa diakses. Izinkan lokasi di browser (butuh HTTPS atau localhost).');
                }
                return;
            }
        }
        if (token !== tokenRute) return;

        try {
            const url = 'https://router.project-osrm.org/route/v1/driving/' +
                posisiSaya.lng + ',' + posisiSaya.lat + ';' + s.lng + ',' + s.lat +
                '?overview=full&geometries=geojson&steps=true';
            const res = await fetch(url);
            const data = await res.json();
            if (token !== tokenRute) return;
            if (data.code !== 'Ok' || !data.routes || !data.routes.length) throw new Error('Rute kosong');
            tampilkanRute(data.routes[0]);
        } catch (e) {
            if (token === tokenRute) panelGagal('Rute tidak ditemukan. Periksa koneksi internet lalu coba lagi.');
        }
    }

    const ARAH = {
        'left': 'kiri', 'sharp left': 'kiri tajam', 'slight left': 'sedikit ke kiri',
        'right': 'kanan', 'sharp right': 'kanan tajam', 'slight right': 'sedikit ke kanan',
        'straight': 'lurus', 'uturn': 'putar balik'
    };
    const IKON = {
        'left': '↰', 'sharp left': '↰', 'slight left': '↖',
        'right': '↱', 'sharp right': '↱', 'slight right': '↗',
        'straight': '↑', 'uturn': '↶'
    };

    function teksLangkah(st) {
        const m = st.maneuver || {};
        const ke = st.name ? ' ke ' + st.name : '';
        const arah = ARAH[m.modifier] || 'lurus';
        switch (m.type) {
            case 'depart': return 'Mulai berkendara' + (st.name ? ' di ' + st.name : '');
            case 'arrive': return 'Anda tiba di tujuan';
            case 'turn':
                if (m.modifier === 'uturn') return 'Putar balik' + ke;
                if (m.modifier === 'straight') return 'Lanjutkan lurus' + ke;
                return 'Belok ' + arah + ke;
            case 'end of road': return 'Di ujung jalan, belok ' + arah + ke;
            case 'merge': return 'Bergabung ke jalur' + ke;
            case 'on ramp':
            case 'off ramp':
            case 'fork': return 'Ambil jalur ' + arah + ke;
            case 'roundabout':
            case 'rotary': return 'Masuk bundaran, ambil exit ke-' + (m.exit || 1) + ke;
            case 'roundabout turn': return 'Di bundaran, belok ' + arah + ke;
            case 'exit roundabout':
            case 'exit rotary': return 'Keluar bundaran' + ke;
            case 'new name':
            case 'continue':
                return (!m.modifier || m.modifier === 'straight')
                    ? 'Lanjutkan lurus' + ke
                    : 'Lanjutkan ke ' + arah + ke;
            default: return 'Lanjutkan' + ke;
        }
    }

    function ikonLangkah(st) {
        const m = st.maneuver || {};
        if (m.type === 'depart') return '🚗';
        if (m.type === 'arrive') return '🏁';
        if (m.type === 'roundabout' || m.type === 'rotary' || m.type === 'roundabout turn') return '⟳';
        return IKON[m.modifier] || '↑';
    }

    function tampilkanRute(rute) {
        const s = stasiunAktif;
        lapisanRute.clearLayers();

        const garis = rute.geometry.coordinates.map(k => [k[1], k[0]]);
        const poly = L.polyline(garis, { color: warnaHijau(), weight: 6, opacity: .9 }).addTo(lapisanRute);
        penandaSaya = L.circleMarker([posisiSaya.lat, posisiSaya.lng], {
            radius: 8, color: '#ffffff', weight: 3, fillColor: '#2563eb', fillOpacity: 1
        }).addTo(lapisanRute).bindPopup('Lokasi kamu');
        peta.fitBounds(poly.getBounds(), { padding: [30, 30] });

        const panel = panelReset();
        panel.append(el('div', 'notice', 'Rute ditemukan.'));

        const kartu = el('div', 'rute-card');
        kartu.append(el('div', 'rute-tujuan', 'Menuju ' + s.nama));
        kartu.append(el('div', 'rute-durasi', formatDurasi(rute.duration)));
        kartu.append(el('div', 'rute-meta',
            formatMeter(rute.distance) + ' · Tiba sekitar ' + formatJam(rute.duration) + ' (mobil)'));

        const aksi = el('div', 'rute-aksi');
        const btnNav = el('button', 'btn-nav', '▶ Mulai Navigasi');
        btnNav.type = 'button';
        const btnBatal = el('button', 'btn-batal', '✕ Batal');
        btnBatal.type = 'button';
        aksi.append(btnNav, btnBatal);
        kartu.append(aksi);

        const navStatus = el('p', 'nav-status');
        navStatus.id = 'navStatus';
        kartu.append(navStatus);

        const daftar = el('div', 'langkah-list');
        ((rute.legs && rute.legs[0] && rute.legs[0].steps) || []).forEach(function (st) {
            const baris = el('div', 'langkah');
            baris.append(el('div', 'ik', ikonLangkah(st)));
            baris.append(el('div', 'tx', teksLangkah(st)));
            baris.append(el('div', 'jr', st.distance > 0 ? formatMeter(st.distance) : ''));
            daftar.append(baris);
        });
        kartu.append(daftar);
        panel.append(kartu);

        btnNavAktif = btnNav;
        btnNav.addEventListener('click', function () {
            if (idWatch !== null) hentikanNavigasi(); else mulaiNavigasi();
        });
        btnBatal.addEventListener('click', batalRute);
    }

    function batalRute() {
        hentikanNavigasi();
        tokenRute++;
        if (lapisanRute) lapisanRute.clearLayers();
        penandaSaya = null;
        if (stasiunAktif && peta) {
            const lat = isNaN(stasiunAktif.lat) ? DEFAULT_LAT : stasiunAktif.lat;
            const lng = isNaN(stasiunAktif.lng) ? DEFAULT_LNG : stasiunAktif.lng;
            peta.setView([lat, lng], 16);
        }
        const p = panelReset();
        p.append(el('div', 'notice', 'Rute dibatalkan.'));
        const b = el('button', 'btn-ulang', 'Tampilkan rute lagi');
        b.type = 'button';
        b.addEventListener('click', hitungRute);
        p.append(b);
    }

    // ================= Navigasi sederhana (peta mengikuti posisi) =================
    function mulaiNavigasi() {
        if (!navigator.geolocation) return;
        const status = $('navStatus');
        if (status) status.textContent = 'Navigasi aktif. Peta mengikuti posisimu.';
        if (btnNavAktif) btnNavAktif.textContent = '■ Hentikan Navigasi';
        $('petaStasiun').scrollIntoView({ behavior: 'smooth', block: 'center' });

        idWatch = navigator.geolocation.watchPosition(function (p) {
            posisiSaya = { lat: p.coords.latitude, lng: p.coords.longitude };
            if (penandaSaya) penandaSaya.setLatLng([posisiSaya.lat, posisiSaya.lng]);
            if (peta) peta.setView([posisiSaya.lat, posisiSaya.lng], 17);

            const s = stasiunAktif;
            if (s && punyaKoordinat(s) &&
                hitungJarak(posisiSaya.lat, posisiSaya.lng, s.lat, s.lng) < 0.05) {
                hentikanNavigasi();
                const st = $('navStatus');
                if (st) st.textContent = 'Anda sudah tiba di stasiun. 🏁';
            }
        }, function () {
            hentikanNavigasi();
            const st = $('navStatus');
            if (st) st.textContent = 'Posisi tidak bisa dilacak. Periksa izin lokasi.';
        }, { enableHighAccuracy: true });
    }

    function hentikanNavigasi() {
        if (idWatch !== null) {
            navigator.geolocation.clearWatch(idWatch);
            idWatch = null;
        }
        if (btnNavAktif) btnNavAktif.textContent = '▶ Mulai Navigasi';
        const st = $('navStatus');
        if (st) st.textContent = '';
    }

    // ================= Modal detail charger =================
    function bukaDetail(c, namaStasiun) {
        $('detailKode').textContent = c.kode;
        $('detailStation').textContent = namaStasiun;
        $('detailDaya').textContent = c.daya + ' kW';
        $('detailKonektor').textContent = c.konektor;
        $('detailJenis').textContent = c.jenis;
        $('detailStatus').textContent = c.status;

        const tombol = $('tombolCharging');
        if (String(c.status).toLowerCase() === 'aktif') {
            tombol.classList.remove('disabled');
            tombol.textContent = 'Mulai Charging ⚡';
            tombol.href = URL_CHARGING;
        } else {
            tombol.classList.add('disabled');
            tombol.textContent = 'Charger Tidak Tersedia';
            tombol.removeAttribute('href');
        }
        $('detailModal').style.display = 'flex';
    }

    function tutupDetail() { $('detailModal').style.display = 'none'; }
    function tutupJikaLuar(event) {
        if (event.target.id === 'detailModal') tutupDetail();
    }
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') tutupDetail();
    });

    // ================= Inisialisasi =================
    $('inputCari').addEventListener('input', function (e) {
        kata = e.target.value;
        halaman = 1;
        renderDaftar();
    });
    $('btnLokasi').addEventListener('click', lokasiSaya);
    $('btnKembali').addEventListener('click', kembaliKeDaftar);
    renderDaftar();
</script>
</body>
</html>