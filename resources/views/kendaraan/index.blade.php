<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Kendaraan Saya</title>
    @include('pengemudi.partials.phone-style')
    <style>
        /* Sembunyikan tombol Profil di navigasi bawah (sama seperti halaman lain) */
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

        .notice,.error,.empty{padding:14px 16px;margin-bottom:16px;border-radius:18px;font-size:13px;line-height:1.6}
        .notice{background:var(--green-soft);color:var(--green-dark)}
        .error{background:#ffe4df;color:#b42318}
        .error ul{margin:0;padding-left:18px}
        .empty{background:#fff;border:1px solid var(--line);color:var(--muted);text-align:center;padding:30px 16px}

        .btn-tambah{display:block;width:100%;margin-bottom:16px;padding:14px;border-radius:16px;text-align:center;font-size:15px;font-weight:700;color:#fff;background:linear-gradient(135deg,var(--green),var(--green-deep));box-shadow:0 10px 22px rgba(61,158,113,.3)}

        .kend{background:#fff;border:1px solid var(--line);border-radius:20px;padding:14px 16px;margin-bottom:12px;box-shadow:0 4px 14px rgba(22,39,72,.05)}
        .kend-top{display:flex;align-items:center;gap:12px}
        .kend-ic{width:46px;height:46px;border-radius:14px;background:var(--green-soft);display:grid;place-items:center;font-size:22px;flex-shrink:0}
        .kend-info{flex:1;min-width:0}
        .kend-info strong{display:block;font-size:14px;margin-bottom:3px;overflow-wrap:anywhere}
        .kend-info span{display:block;font-size:12px;color:var(--muted)}
        .kend-no{font-size:11px;font-weight:700;color:var(--green-dark);background:var(--green-soft);padding:4px 10px;border-radius:8px;white-space:nowrap}
        .kend-row{display:flex;justify-content:space-between;gap:12px;margin-top:12px;padding-top:12px;border-top:1px solid var(--line);font-size:13px}
        .kend-row span:first-child{color:var(--muted)}
        .kend-row b{text-align:right}
        .chips{display:flex;flex-wrap:wrap;gap:8px;margin-top:10px}
        .chip{padding:6px 12px;border-radius:10px;background:var(--green-soft);color:var(--green-dark);font-size:11.5px;font-weight:600}
        .chip.kosong{background:#ffedd5;color:#9a3412}
        .aksi{display:flex;gap:10px;margin-top:14px}
        .aksi form{flex:1;margin:0}
        .btn-edit,.btn-hapus{display:block;width:100%;padding:11px;border-radius:14px;text-align:center;font:inherit;font-size:13px;font-weight:700;cursor:pointer}
        .aksi > a{flex:1}
        .btn-edit{border:0;color:#fff;background:linear-gradient(135deg,var(--green),var(--green-deep))}
        .btn-hapus{border:1px solid #fecaca;background:#fff;color:#dc2626}
        .btn-hapus:hover{background:#fee2e2}
        .btn-hapus[disabled]{background:#f3f4f6;border-color:#e5e7eb;color:#9ca3af;cursor:not-allowed}
        .btn-hapus[disabled]:hover{background:#f3f4f6}
        .catatan-hapus{margin:8px 0 0;font-size:11.5px;color:var(--muted);line-height:1.5}
    </style>
</head>
<body class="in-phone">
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
                        <h1>Kendaraan Saya 🚗</h1>
                    </div>
                </div>
            </div>
            <p class="sub">Kelola kendaraan dan tipe konektornya.</p>
        </div>

        <div class="body">

            @if (session('success'))
                <div class="notice">✓ {{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <a href="{{ route('pengemudi.kendaraan.create') }}" class="btn-tambah">
                + Tambah Kendaraan
            </a>

            @if ($kendaraans->isEmpty())
                <div class="empty">
                    Belum ada kendaraan yang terdaftar.
                </div>
            @else
                @foreach ($kendaraans as $kendaraan)
                    <div class="kend">
                        <div class="kend-top">
                            <div class="kend-ic">🚗</div>
                            <div class="kend-info">
                                <strong>{{ $kendaraan->merk }} {{ $kendaraan->model }}</strong>
                                <span>{{ $kendaraan->no_plat }}</span>
                            </div>
                            <span class="kend-no">#{{ $loop->iteration }}</span>
                        </div>

                        <div class="kend-row">
                            <span>Kapasitas Baterai</span>
                            <b>{{ $kendaraan->kapasitas_baterai }} kWh</b>
                        </div>

                        <div class="chips">
                            @forelse ($kendaraan->tipeKonektors as $konektor)
                                <span class="chip">{{ $konektor->nama_konektor }}</span>
                            @empty
                                <span class="chip kosong">Belum diatur</span>
                            @endforelse
                        </div>

                        <div class="aksi">
                            <a href="{{ route('pengemudi.kendaraan.edit', $kendaraan->id_kendaraan) }}"
                               class="btn-edit">
                                Edit
                            </a>
                            @if ($kendaraan->sesi_charger_count > 0)
                                {{-- Punya riwayat sesi charging: tidak boleh dihapus --}}
                                <button type="button" class="btn-hapus" disabled
                                        title="Tidak bisa dihapus karena sudah punya riwayat charging">
                                    Hapus
                                </button>
                            @else
                                <form action="{{ route('pengemudi.kendaraan.destroy', $kendaraan->id_kendaraan) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-hapus">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                        @if ($kendaraan->sesi_charger_count > 0)
                            <p class="catatan-hapus">Kendaraan ini sudah punya riwayat sesi charging sehingga tidak dapat dihapus.</p>
                        @endif
                    </div>
                @endforeach
            @endif

        </div>
    </div>

    @include('pengemudi.partials.bottom-nav')
</div>
</body>
</html>