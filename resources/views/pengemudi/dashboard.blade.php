<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Dashboard Pengemudi</title>
    @include('pengemudi.partials.phone-style')
    <style>
        /* Sembunyikan tombol Profil di navigasi bawah (ikon Profil di header tetap ada) */
        .phone > :not(.screen) a[href*="profile"]{display:none !important}

        /* Warna hijau berhenti tepat di bawah nama kendaraan */
        .phone .hero{height:auto !important;min-height:0 !important;padding-bottom:22px !important}
        .phone .body{margin-top:0 !important;padding-top:4px !important}

        .hero-top .actions{margin-left:auto}
        .greet{margin-top:18px}
        .greet h2{margin:0 0 6px;font-size:22px}
        .greet p{margin:0;font-size:13px;opacity:.92}
        .tambah{display:inline-block;margin-top:4px;padding:8px 14px;border-radius:999px;background:rgba(255,255,255,.2);color:#fff;font-size:13px;font-weight:700}
        .tambah:hover{background:rgba(255,255,255,.32)}

        .cari{display:flex;align-items:center;gap:12px;padding:10px 16px 10px 10px;background:#fff;border:1px solid var(--line);border-radius:999px;box-shadow:0 4px 14px rgba(22,39,72,.05);transition:.2s}
        .cari:hover{border-color:var(--green)}
        .cari img,.cari svg{width:46px;height:46px;flex-shrink:0;object-fit:contain}
        .cari span{font-size:13px;color:var(--muted)}
        .cari .go{margin-left:auto;font-size:22px;color:var(--green-dark)}

        .act-top{display:flex;align-items:center;gap:12px}
        .act-ic{width:46px;height:46px;border-radius:14px;background:var(--green-soft);display:grid;place-items:center;font-size:22px;flex-shrink:0}
        .act-top strong{display:block;font-size:14px;margin-bottom:3px}
        .act-top span{font-size:12px;color:var(--muted)}
        .act-top .go{margin-left:auto;font-size:22px;color:var(--green-dark)}
        a.card{display:block}

        .detail{margin-top:12px;border-top:1px solid var(--line)}
        .pill{display:inline-block;padding:4px 10px;border-radius:8px;font-size:11px;font-weight:700;background:#dcfce7;color:#15803d}
        .pill.menunggu{background:#ffedd5;color:#9a3412}
        .pill.berlangsung{background:#dbeafe;color:#1d4ed8}
        .alert{display:block;margin-top:14px;padding:14px 16px;border-radius:18px;background:#ffedd5;color:#9a3412;font-size:13px;line-height:1.6}
        .alert b{display:block}
        .btn{display:block;margin-top:12px;padding:11px;border-radius:14px;text-align:center;font-size:13px;font-weight:700;color:#fff;background:linear-gradient(135deg,var(--green),var(--green-deep))}
    </style>
</head>
<body class="in-phone">
@php
    $aktivitas = $aktivitasTerakhir ?? null;
    $sesi = ($aktivitas && $aktivitas->status === 'berlangsung') ? $aktivitas : null;

    // Akun dan data pengemudi yang sedang login (sama seperti di KendaraanController)
    $user = auth()->user();
    $pengemudi = $user?->pengemudi;

    // Ambil kolom nama (nama, nama_..., nm_..., name, username)
    $cariNama = fn ($model) => collect($model?->getAttributes())->first(
        fn ($isi, $kolom) => is_string($isi) && $isi !== ''
            && preg_match('/^(nama|nm_|name$|username$)/i', (string) $kolom)
    );

    $nama = $namaPengemudi
        ?? $pengemudi?->nma_user
        ?? $cariNama($user)
        ?? 'Pengemudi';

    // Kendaraan terbaru milik pengemudi yang login
    $mobil = $pengemudi
    ? \App\Models\Kendaraan::where('user_id', $user->id_user)
        ->orderByDesc('id_kendaraan')
        ->first()
    : null;
@endphp
<div class="phone">
    <div class="screen">

        <!-- HEADER -->
        <div class="hero">
            <div class="hero-top">
                <div class="actions">
                    <a href="{{ route('pengemudi.notifikasi.index') }}" class="act" title="Notifikasi" aria-label="Notifikasi">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                            <path d="M10 21h4"/>
                        </svg>
                        @if($jumlahNotifikasi > 0)
                            <span class="badge-n">{{ $jumlahNotifikasi > 99 ? '99+' : $jumlahNotifikasi }}</span>
                        @endif
                    </a>
                    <a href="{{ route('pengemudi.profile') }}" class="act" title="Profil" aria-label="Profil">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M5 21a7 7 0 0 1 14 0"/>
                        </svg>
                    </a>
                    <form action="{{ route('pengemudi.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="act out" title="Logout" aria-label="Logout">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10 17l5-5-5-5"/>
                                <path d="M15 12H3"/>
                                <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>

            <div class="greet">
                <h2>Halo, {{ $nama }} 👋</h2>
                @if ($mobil)
                    <p>{{ $mobil->merk }} {{ $mobil->model }}</p>
                @else
                    <a href="{{ route('pengemudi.kendaraan.create') }}" class="tambah">+ Tambah Kendaraan</a>
                @endif
            </div>
        </div>

        <div class="body">

            <!-- CARI CHARGING -->
            <div class="sec">Cari Charging</div>
            <a href="{{ route('pengemudi.station.index') }}" class="cari">
                <img src="{{ asset('images/ikon-peta.png') }}" alt=""
                     onerror="this.hidden=true;this.nextElementSibling.removeAttribute('hidden')">
                <svg viewBox="0 0 48 48" hidden aria-hidden="true">
                    <path d="M4 32l12-8 14 4 14-6v14l-14 8-14-4-12 6z" fill="#e5e7eb"/>
                    <path d="M24 4a11 11 0 0 0-11 11c0 8 11 19 11 19s11-11 11-19A11 11 0 0 0 24 4z" fill="#dc2626"/>
                    <circle cx="24" cy="15" r="4" fill="#fff"/>
                </svg>
                <span>Lihat stasiun charging</span>
                <span class="go">›</span>
            </a>

            <!-- KELUHAN (dipindah ke atas supaya terlihat tanpa scroll) -->
            <div class="sec">Bantuan</div>
            <a href="{{ route('pengemudi.keluhan.index') }}" class="card">
                <div class="act-top">
                    <div class="act-ic">📩</div>
                    <div>
                        <strong>Keluhan</strong>
                        <span>Kirim keluhan atau minta bantuan Operator.</span>
                    </div>
                    <span class="go">›</span>
                </div>
            </a>

            <!-- TAGIHAN -->
            @if ($aktivitas && ($aktivitas->status_byr ?? null) === 'menunggu')
                <a href="{{ route('pengemudi.riwayat.index') }}" class="alert">
                    <b>⚠ Pembayaran menunggu</b>
                    Sesi #{{ $aktivitas->id_sesi }} • Rp{{ number_format($aktivitas->total_bayar ?? 0, 0, ',', '.') }}
                </a>
            @endif

            <!-- SESI AKTIF / TERAKHIR -->
            <div class="sec">{{ $sesi ? 'Sedang Charging' : 'Charging Terakhir' }}</div>
            <a class="card" href="{{ $sesi ? route('pengemudi.charging.index') : ($aktivitas ? route('pengemudi.riwayat.index') : route('pengemudi.station.index')) }}">
                @if ($aktivitas)
                    <div class="act-top">
                        <div class="act-ic">⚡</div>
                        <div>
                            <strong>{{ $aktivitas->nama_st ?? 'Sesi #'.$aktivitas->id_sesi }}</strong>
                            <span>{{ \Carbon\Carbon::parse($aktivitas->wkt_mulai)->format('d M Y, H:i') }}</span>
                        </div>
                    </div>
                    <div class="detail">
                        <div class="row"><span>Charger</span><b>{{ $aktivitas->kd_charger ?? '-' }}</b></div>
                        <div class="row"><span>Energi</span><b>{{ number_format($aktivitas->energi_pakai ?? 0, 2, ',', '.') }} kWh</b></div>
                        <div class="row"><span>Total Biaya</span><b>Rp{{ number_format($aktivitas->total_bayar ?? 0, 0, ',', '.') }}</b></div>
                        <div class="row">
                            <span>Status</span>
                            <span class="pill {{ $aktivitas->status }}">{{ ucfirst($aktivitas->status) }}</span>
                        </div>
                    </div>
                    <span class="btn">{{ $sesi ? 'Lihat Sesi Aktif' : 'Lihat Riwayat' }} ›</span>
                @else
                    <div class="act-top">
                        <div class="act-ic">⚡</div>
                        <div>
                            <strong>Belum ada sesi charging</strong>
                            <span>Ketuk untuk mencari stasiun charging.</span>
                        </div>
                    </div>
                @endif
            </a>

        </div>
    </div>

    <!-- NAVIGASI -->
    @include('pengemudi.partials.bottom-nav')
</div>
</body>
</html>