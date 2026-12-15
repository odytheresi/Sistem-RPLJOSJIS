<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Notifikasi Pengemudi</title>
    @include('pengemudi.partials.phone-style')
    <style>
        .phone > :not(.screen) a[href*="profile"]{display:none !important}

        .phone *{box-sizing:border-box}
        .phone .hero{height:auto !important;min-height:0 !important;padding-bottom:22px !important}
        .phone .body{margin-top:0 !important;padding-top:16px !important}
        .hero .sub{margin:8px 0 0;font-size:12.5px;line-height:1.5;opacity:.92}

        .top-row{display:flex;align-items:center;gap:12px}
        .back-btn{width:40px;height:40px;border-radius:14px;background:rgba(255,255,255,.2);color:#fff;display:grid;place-items:center;flex-shrink:0}
        .back-btn:hover{background:rgba(255,255,255,.32)}
        .back-btn svg{width:20px;height:20px}

        .notice{padding:14px 16px;margin-bottom:16px;border-radius:18px;font-size:13px;line-height:1.6;background:var(--green-soft);color:var(--green-dark)}

        .btn-semua{display:block;width:100%;margin-bottom:14px;padding:12px;border:1.5px solid var(--green);border-radius:14px;background:#fff;color:var(--green-dark);font:inherit;font-size:13px;font-weight:700;cursor:pointer;transition:.2s}
        .btn-semua:hover{background:var(--green-soft)}

        .notif-form{margin:0 0 10px}
        .notif{display:flex;gap:12px;align-items:flex-start;width:100%;text-align:left;font:inherit;color:inherit;cursor:pointer;background:#fff;border:1px solid var(--line);border-radius:18px;padding:14px 16px;box-shadow:0 4px 14px rgba(22,39,72,.05);transition:.2s}
        .notif:hover,.notif:focus{outline:none;border-color:var(--green);transform:translateY(-1px)}
        .notif.baru{background:var(--green-soft);border-color:#a6d8bf}

        .notif-ic{width:42px;height:42px;border-radius:14px;background:var(--green-soft);display:grid;place-items:center;font-size:20px;flex-shrink:0}
        .notif.baru .notif-ic{background:#fff}
        .notif-isi{flex:1;min-width:0}
        .notif-judul{display:flex;align-items:center;gap:8px;font-size:14px;font-weight:800;margin-bottom:4px}
        .titik{width:8px;height:8px;border-radius:50%;background:var(--green);flex-shrink:0}
        .notif-teks{font-size:12.5px;line-height:1.55;color:#475569;overflow-wrap:anywhere}
        .notif-foot{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-top:8px;font-size:11.5px;color:var(--muted)}
        .notif-foot .go{color:var(--green-dark);font-weight:700}

        .kosong{text-align:center;background:#fff;padding:36px 20px;border-radius:20px;border:1px solid var(--line);color:var(--muted)}
        .kosong-icon{font-size:40px;margin-bottom:10px}
        .kosong h3{margin:0 0 8px;font-size:15px;color:var(--green-dark)}
        .kosong p{font-size:13px;margin:0}

        .paging{margin-top:12px}
    </style>
</head>
<body class="in-phone">
@php
    $ikon = ['charging' => '⚡', 'pembayaran' => '💳', 'keluhan' => '💬'];
@endphp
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
                        <h1>Notifikasi 🔔</h1>
                    </div>
                </div>
            </div>
            <p class="sub">{{ $jumlahBelumDibaca }} notifikasi belum dibaca</p>
        </div>

        <div class="body">

            @if (session('success'))
                <div class="notice">{{ session('success') }}</div>
            @endif

            @if ($jumlahBelumDibaca > 0)
                <form action="{{ route('pengemudi.notifikasi.baca-semua') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-semua">Tandai Semua Dibaca</button>
                </form>
            @endif

            @forelse ($notifikasi as $item)
                <form action="{{ route('pengemudi.notifikasi.baca', $item->id_notif) }}" method="POST" class="notif-form">
                    @csrf
                    <button type="submit" class="notif {{ !$item->status_baca ? 'baru' : '' }}">
                        <div class="notif-ic">{{ $ikon[$item->jenis] ?? '🔔' }}</div>
                        <div class="notif-isi">
                            <div class="notif-judul">
                                {{ $item->judul }}
                                @if (!$item->status_baca)<span class="titik"></span>@endif
                            </div>
                            <div class="notif-teks">{{ $item->isi }}</div>
                            <div class="notif-foot">
                                <span>{{ $item->waktu ? \Carbon\Carbon::parse($item->waktu)->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB' : '-' }}</span>
                                <span class="go">Lihat ›</span>
                            </div>
                        </div>
                    </button>
                </form>
            @empty
                <div class="kosong">
                    <div class="kosong-icon">🔔</div>
                    <h3>Belum Ada Notifikasi</h3>
                    <p>Notifikasi charging, pembayaran, dan balasan keluhan akan muncul di sini.</p>
                </div>
            @endforelse

            <div class="paging">{{ $notifikasi->links() }}</div>

        </div>
    </div>

    <!-- NAVIGASI -->
    @include('pengemudi.partials.bottom-nav')
</div>
</body>
</html>