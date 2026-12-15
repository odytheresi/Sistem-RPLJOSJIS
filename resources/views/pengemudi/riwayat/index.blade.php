<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Riwayat Aktivitas</title>
    @include('pengemudi.partials.phone-style')
    <style>
        /* Sembunyikan tombol Profil di navigasi bawah (sama seperti halaman lain) */
        .phone > :not(.screen) a[href*="profile"]{display:none !important}

        .phone *{box-sizing:border-box}
        .phone .hero{height:auto !important;min-height:0 !important;padding-bottom:22px !important}
        .phone .body{margin-top:0 !important;padding-top:16px !important}
        .hero .sub{margin:8px 0 0;font-size:12.5px;line-height:1.5;opacity:.92}
        .phone p{font-size:13px;line-height:1.5}

        /* Header */
        .top-row{display:flex;align-items:center;gap:12px}
        .back-btn{width:40px;height:40px;border-radius:14px;background:rgba(255,255,255,.2);color:#fff;display:grid;place-items:center;flex-shrink:0}
        .back-btn:hover{background:rgba(255,255,255,.32)}
        .back-btn svg{width:20px;height:20px}

        /* Tab */
        .tab-menu{display:flex;gap:8px;margin-bottom:16px;padding:5px;background:#fff;border:1px solid var(--line);border-radius:16px;box-shadow:0 4px 14px rgba(22,39,72,.05)}
        .tab-btn{flex:1;border:0;background:transparent;color:var(--muted);padding:11px 8px;border-radius:12px;font:inherit;font-size:12.5px;font-weight:700;cursor:pointer;transition:.2s}
        .tab-btn.active{background:linear-gradient(135deg,var(--green),var(--green-deep));color:#fff;box-shadow:0 8px 18px rgba(61,158,113,.28)}
        .tab-content{display:none}
        .tab-content.active{display:block}

        /* Warna status */
        .status{display:inline-block;padding:4px 10px;border-radius:8px;font-size:11px;font-weight:700;text-transform:capitalize;white-space:nowrap}
        .selesai,.berhasil{background:#dcfce7;color:#15803d}
        .berlangsung,.diproses{background:#dbeafe;color:#1d4ed8}
        .menunggu{background:#ffedd5;color:#9a3412}
        .dibatalkan,.gagal,.ditolak{background:#fee2e2;color:#b91c1c}

        /* Daftar transaksi (ringkas) */
        .trx{background:#fff;border:1px solid var(--line);border-radius:18px;padding:14px 16px;margin-bottom:10px;box-shadow:0 4px 14px rgba(22,39,72,.05);cursor:pointer;transition:.2s}
        .trx:hover,.trx:focus{outline:none;border-color:var(--green);transform:translateY(-1px)}
        .trx-stat{font-size:11.5px;font-weight:800;letter-spacing:.3px;text-transform:uppercase;margin-bottom:8px}
        .trx-stat.selesai{color:#15803d;background:none}
        .trx-stat.berlangsung{color:#1d4ed8;background:none}
        .trx-stat.menunggu{color:#9a3412;background:none}
        .trx-stat.dibatalkan,.trx-stat.gagal{color:#b91c1c;background:none}
        .trx-row{display:flex;justify-content:space-between;align-items:flex-start;gap:12px}
        .trx-judul{flex:1;min-width:0;font-size:14px;font-weight:700;line-height:1.45;overflow-wrap:anywhere}
        .trx-judul span{display:block;font-weight:500;font-size:12.5px;color:var(--muted)}
        .trx-nominal{font-size:14px;font-weight:800;white-space:nowrap}
        .trx-foot{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-top:10px;font-size:11.5px;color:var(--muted)}
        .trx-foot .belum{color:#9a3412;font-weight:700}

        /* Keluhan (ringkas) */
        .keluhan-card{background:#fff;border:1px solid var(--line);border-radius:18px;padding:14px 16px;margin-bottom:10px;box-shadow:0 4px 14px rgba(22,39,72,.05)}
        .keluhan-header{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:10px}
        .sesi-title{margin:0;font-size:14px;font-weight:800}
        .keluhan-tanggal{color:var(--muted);font-size:12px;margin-top:4px}
        .keluhan-isi{background:var(--green-soft);padding:12px 14px;border-radius:14px;font-size:13px;line-height:1.6;white-space:pre-wrap;overflow-wrap:anywhere}
        .keluhan-tanggapan{margin-top:10px;background:#fff;border:1.5px solid var(--green);padding:12px 14px;border-radius:14px;font-size:13px;line-height:1.6;color:var(--green-dark)}

        /* Kosong */
        .kosong{text-align:center;background:#fff;padding:36px 20px;border-radius:20px;border:1px solid var(--line);color:var(--muted)}
        .kosong-icon{font-size:40px;margin-bottom:10px}
        .kosong h3{margin:0 0 8px;font-size:15px;color:var(--green-dark)}
        .kosong p{font-size:13px;margin:0}

        /* Detail transaksi (bottom sheet) */
        .sheet{display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.55);justify-content:center;align-items:flex-end}
        .sheet.buka{display:flex}
        .sheet-isi{position:relative;width:100%;max-width:430px;max-height:88vh;overflow-y:auto;background:#fff;border-radius:24px 24px 0 0;padding:22px 20px calc(22px + env(safe-area-inset-bottom,0px));animation:naik .22s ease}
        @keyframes naik{from{transform:translateY(40px);opacity:0}to{transform:translateY(0);opacity:1}}
        .sheet-tutup{position:absolute;right:16px;top:10px;font-size:26px;line-height:1;border:0;background:none;color:var(--muted);cursor:pointer}
        .sheet-isi h3{margin:0 0 4px;font-size:16px}
        .sheet-tgl{font-size:12px;color:var(--muted);margin-bottom:12px}
        .sheet-total{background:var(--green-soft);border:1.5px solid var(--green);border-radius:16px;padding:12px 14px;margin:12px 0}
        .sheet-total small{display:block;color:var(--muted);font-size:12px;margin-bottom:4px}
        .sheet-total strong{color:var(--green-dark);font-size:22px;font-weight:800}
        .d-row{display:flex;justify-content:space-between;gap:14px;padding:11px 0;border-bottom:1px solid var(--line);font-size:13px}
        .d-row:last-of-type{border-bottom:0}
        .d-row span:first-child{color:var(--muted)}
        .d-row strong,.d-row b{text-align:right;font-weight:700;overflow-wrap:anywhere}
        .btn-bukti,.btn-bayar{display:block;width:100%;margin-top:14px;padding:13px;border-radius:16px;text-align:center;font-size:14px;font-weight:700;color:#fff}
        .btn-bayar{background:linear-gradient(135deg,var(--green),var(--green-deep));box-shadow:0 10px 22px rgba(61,158,113,.3)}
        .btn-bukti{background:var(--green-dark)}
    </style>
</head>
<body class="in-phone">
<div class="phone">
    <div class="screen">

        <!-- HEADER -->
        <div class="hero">
            <div class="hero-top">
                <div class="top-row">
                    <a href="{{ route('pengemudi.dashboard') }}" class="back-btn" title="Kembali" aria-label="Kembali">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                    </a>
                    <div>
                        <small>Sistem Manajemen Charging EV</small>
                        <h1>Riwayat Aktivitas 🕘</h1>
                    </div>
                </div>
            </div>
            <p class="sub">Lihat riwayat charging dan keluhan kamu.</p>
        </div>

        <div class="body">

            <div class="tab-menu">
                <button type="button" class="tab-btn active" onclick="bukaTab('charging', this)">
                    ⚡ Riwayat Charging
                </button>
                <button type="button" class="tab-btn" onclick="bukaTab('keluhan', this)">
                    📋 Riwayat Keluhan
                </button>
            </div>

            {{-- TAB CHARGING --}}
            <div id="tab-charging" class="tab-content active">
                @forelse ($riwayat as $item)
                    @php
                        $durasiMenit = (int) ($item->durasi ?? 0);
                        $durasiTeks  = $durasiMenit > 0 ? $durasiMenit . ' menit' : '< 1 menit';
                        $statusByr   = $item->status_byr ?? 'menunggu';
                    @endphp

                    {{-- Baris ringkas --}}
                    <div class="trx" role="button" tabindex="0"
                         onclick="bukaSheet('sheet-{{ $item->id_sesi }}')"
                         onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();bukaSheet('sheet-{{ $item->id_sesi }}')}">
                        <div class="trx-stat {{ $item->status }}">{{ $item->status }}</div>
                        <div class="trx-row">
                            <div class="trx-judul">
                                {{ $item->nama_st }}
                                <span>{{ $item->merk }} {{ $item->model }} · {{ $item->kd_charger }}</span>
                            </div>
                            <div class="trx-nominal">-Rp{{ number_format($item->total_bayar ?? 0, 0, ',', '.') }}</div>
                        </div>
                        <div class="trx-foot">
                            <span>{{ \Carbon\Carbon::parse($item->wkt_mulai)->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</span>
                            @if ($item->status_byr == 'menunggu' && $item->id_transaksi)
                                <span class="belum">Belum dibayar</span>
                            @else
                                <span>Lihat detail ›</span>
                            @endif
                        </div>
                    </div>

                    {{-- Detail transaksi --}}
                    <div class="sheet" id="sheet-{{ $item->id_sesi }}" onclick="tutupJikaLuar(event, this)">
                        <div class="sheet-isi">
                            <button type="button" class="sheet-tutup" onclick="tutupSheet(this.closest('.sheet'))" aria-label="Tutup">&times;</button>
                            <h3>Sesi Charging #{{ $item->id_sesi }}</h3>
                            <div class="sheet-tgl">📅 {{ \Carbon\Carbon::parse($item->wkt_mulai)->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</div>
                            <span class="status {{ $item->status }}">{{ ucfirst($item->status) }}</span>

                            <div class="sheet-total">
                                <small>Total Biaya Charging</small>
                                <strong>Rp {{ number_format($item->total_bayar ?? 0, 0, ',', '.') }}</strong>
                            </div>

                            <div class="d-row"><span>🚗 Kendaraan</span><strong>{{ $item->merk }} {{ $item->model }} ({{ $item->no_plat }})</strong></div>
                            <div class="d-row"><span>📍 Stasiun Charging</span><strong>{{ $item->nama_st }}</strong></div>
                            <div class="d-row"><span>⚡ Charger</span><strong>{{ $item->kd_charger }}</strong></div>
                            <div class="d-row"><span>🔋 Energi Digunakan</span><strong>{{ number_format($item->energi_pakai, 2, ',', '.') }} kWh</strong></div>
                            <div class="d-row"><span>⏱ Durasi Charging</span><strong>{{ $durasiTeks }}</strong></div>
                            <div class="d-row">
                                <span>💳 Status Pembayaran</span>
                                <b><span class="status {{ $statusByr }}">{{ ucfirst($item->status_byr ?? 'Belum ada transaksi') }}</span></b>
                            </div>

                            {{-- Tombol pembayaran --}}
                            @if ($item->status_byr == 'menunggu' && $item->id_transaksi)
                                <a href="{{ route('pengemudi.pembayaran.index') }}" class="btn-bayar">
                                    Bayar Sekarang →
                                </a>
                            {{-- Tombol bukti pembayaran --}}
                            @elseif ($item->status_byr == 'berhasil' && $item->id_transaksi)
                                <a href="{{ route('pengemudi.pembayaran.bukti', ['id' => $item->id_transaksi]) }}" class="btn-bukti">
                                    Lihat Bukti Pembayaran →
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="kosong">
                        <div class="kosong-icon">⚡</div>
                        <h3>Belum Ada Riwayat Charging</h3>
                        <p>Riwayat sesi charging kamu akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>

            {{-- TAB KELUHAN --}}
            <div id="tab-keluhan" class="tab-content">
                @forelse ($keluhan as $item)
                 @php
                    $tglKirim   = data_get($item, 'created_at');
                    $isiKeluhan = data_get($item, 'isi_keluhan');
                    $balasan    = data_get($item, 'balasan');
                    $tglBalas   = data_get($item, 'dibalas_at');
                    $statusK    = data_get($item, 'status', 'menunggu');
                @endphp
                  <div class="keluhan-card">
                    <div class="keluhan-header">
                        <div>
                            <h3 class="sesi-title">Keluhan #{{ $item->id_keluhan }}</h3>
                            <div class="keluhan-tanggal">
                                📅 {{ $tglKirim ? \Carbon\Carbon::parse($tglKirim)->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB' : '-' }}
                            </div>
                        </div>
                        <span class="status {{ $statusK }}">{{ ucfirst($statusK) }}</span>
                    </div>
                    <div class="keluhan-isi">{{ $isiKeluhan }}</div>
                    <div class="keluhan-tanggapan">
                        <strong>💬 Tanggapan Operator</strong>
                        <div style="margin-top:8px; white-space:pre-line;">{{ $balasan ?: 'Belum ada tanggapan dari Operator.' }}</div>
                        @if ($balasan && $tglBalas)
                            <div style="margin-top:6px;font-size:11px;color:var(--muted);">
                                Dibalas {{ \Carbon\Carbon::parse($tglBalas)->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="kosong">
                    <div class="kosong-icon">📋</div>
                    <h3>Belum Ada Riwayat Keluhan</h3>
                    <p>Keluhan yang kamu kirim akan muncul di sini.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

    <!-- NAVIGASI -->
    @include('pengemudi.partials.bottom-nav')
</div>

<script>
    function bukaTab(tab, tombol) {
        document.querySelectorAll('.tab-content').forEach(function(item) {
            item.classList.remove('active');
        });
        document.querySelectorAll('.tab-btn').forEach(function(item) {
            item.classList.remove('active');
        });
        document.getElementById('tab-' + tab).classList.add('active');
        tombol.classList.add('active');
    }

    if (location.hash === '#keluhan') {
        var tombolKeluhan = document.querySelectorAll('.tab-btn')[1];
        if (tombolKeluhan) bukaTab('keluhan', tombolKeluhan);
    }

    function bukaSheet(id) {
        document.getElementById(id).classList.add('buka');
    }
    function tutupSheet(el) {
        if (el) el.classList.remove('buka');
    }
    function tutupJikaLuar(event, el) {
        if (event.target === el) tutupSheet(el);
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.sheet.buka').forEach(tutupSheet);
        }
    });
</script>
</body>
</html>