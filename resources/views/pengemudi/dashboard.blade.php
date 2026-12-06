<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengemudi</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #e8e9bb;
            color: #1f2937;
            padding-bottom: 100px;
        }
        /* HEADER */
        .header {
            background: #3d9e71;
            color: white;
            padding: 28px 20px 50px;
            border-radius: 0 0 22px 22px;
        }
        .header-content {
            max-width: 1000px;
            margin: auto;
        }
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }
        .small-text {
            font-size: 13px;
            opacity: .9;
            margin-bottom: 8px;
        }
        .header h1 {
            font-size: 25px;
            margin: 0;
            line-height: 1.3;
        }
        .header-actions {
            display: flex;
            gap: 7px;
            flex-shrink: 0;
        }
        .header-action {
            position: relative;
            width: 40px;
            height: 40px;
            background: white;
            color: #166534;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }
        .header-action svg {
            width: 21px;
            height: 21px;
        }
        .header-logout-form {
            margin: 0;
        }
        .header-action.logout {
            color: #dc2626;
        }
        .notification-badge {
            position: absolute;
            top: -6px;
            right: -6px;
            background: #dc2626;
            color: white;
            border-radius: 50%;
            min-width: 18px;
            height: 18px;
            padding: 2px 4px;
            font-size: 10px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        /* CONTENT */
        .container {
            width: 100%;
            max-width: 1000px;
            margin: -25px auto 0;
            padding: 0 20px;
            position: relative;
        }
        .section-title {
            font-size: 19px;
            font-weight: bold;
            margin: 25px 0 14px;
        }
        /* STATUS AKUN */
        .status-card {
            background: white;
            border-radius: 15px;
            padding: 18px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
        }
        .status-title {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 8px;
        }
        .status {
            display: flex;
            align-items: center;
            gap: 9px;
            font-weight: bold;
            font-size: 14px;
        }
        .status-dot {
            width: 11px;
            height: 11px;
            background: #22c55e;
            border-radius: 50%;
        }
        /* RINGKASAN */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .summary-card {
            background: white;
            border-radius: 15px;
            padding: 17px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
            min-width: 0;
        }
        .summary-icon {
            width: 39px;
            height: 39px;
            border-radius: 11px;
            background: #ccfbf1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            margin-bottom: 11px;
        }
        .summary-label {
            color: #6b7280;
            font-size: 12px;
            margin-bottom: 5px;
        }
        .summary-number {
            font-size: 25px;
            font-weight: bold;
            color: #16835e;
        }
        .summary-description {
            color: #6b7280;
            font-size: 11px;
            margin-top: 4px;
        }
        /* AKTIVITAS TERAKHIR */
        .activity-card {
            background: white;
            padding: 18px;
            border-radius: 15px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }
        .activity-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 15px;
        }
        .activity-icon {
            width: 42px;
            height: 42px;
            background: #ccfbf1;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            flex-shrink: 0;
        }
        .activity-heading strong {
            display: block;
            font-size: 14px;
            margin-bottom: 4px;
        }
        .activity-heading small {
            color: #6b7280;
            font-size: 11px;
        }
        .activity-detail {
            border-top: 1px solid #e5e7eb;
            padding-top: 12px;
            font-size: 13px;
            line-height: 2;
        }
        .activity-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
        }
        .activity-row span:first-child {
            color: #6b7280;
        }
        .activity-row strong {
            text-align: right;
            overflow-wrap: anywhere;
        }
        .activity-status {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: bold;
            background: #dcfce7;
            color: #15803d;
        }
        .activity-status.menunggu {
            background: #fef3c7;
            color: #92400e;
        }
        .activity-status.berlangsung {
            background: #dbeafe;
            color: #1d4ed8;
        }
        .activity-status.dibatalkan,
        .activity-status.gagal {
            background: #fee2e2;
            color: #b91c1c;
        }
        .empty-activity {
            color: #6b7280;
            font-size: 13px;
            line-height: 1.6;
        }
        .activity-link {
            display: inline-block;
            margin-top: 13px;
            color: #0f766e;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
        }
        /* INFORMASI TAMBAHAN */
        .info-card {
            background: white;
            border-radius: 15px;
            padding: 17px;
            margin-top: 14px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            padding: 9px 0;
            border-bottom: 1px solid #f1f5f9;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-row span {
            color: #6b7280;
        }
        .info-row strong {
            text-align: right;
        }
        .info-link {
            color: #0f766e;
            text-decoration: none;
        }

        /* RESPONSIVE */
        @media (min-width: 700px) {
            .summary-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        @media (max-width: 420px) {
            .header {
                padding: 23px 15px 43px;
            }
            .header h1 {
                font-size: 20px;
            }
            .header-action {
                width: 35px;
                height: 35px;
            }
            .header-action svg {
                width: 19px;
                height: 19px;
            }
            .container {
                padding: 0 13px;
            }
            .summary-card {
                padding: 14px;
            }
            .summary-number {
                font-size: 22px;
            }
            .summary-label {
                font-size: 11px;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="header">
        <div class="header-content">
            <div class="header-top">

                <div>
                    <div class="small-text">
                        Sistem Manajemen Charging EV
                    </div>

                    <h1>
                        SELAMAT DATANG
                    </h1>
                    <h1>
                        {{ Auth::guard('pengemudi')->user()->nma_user ?? 'PENGEMUDI' }}
                    </h1>
                    <div class="tanggal-dashboard">
                        📅 {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
                    </div>
                </div>

                <div class="header-actions">

                    <!-- NOTIFIKASI -->
                    <a href="{{ route('pengemudi.notifikasi.index') }}"
                       class="header-action"
                       title="Notifikasi">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                            <path d="M10 21h4"/>
                        </svg>

                        @if($jumlahNotifikasi > 0)
                            <span class="notification-badge">
                                {{ $jumlahNotifikasi > 99 ? '99+' : $jumlahNotifikasi }}
                            </span>
                        @endif
                    </a>

                    <!-- PROFIL -->
                    <a href="{{ route('pengemudi.profile') }}"
                       class="header-action"
                       title="Profil">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M5 21a7 7 0 0 1 14 0"/>
                        </svg>
                    </a>

                    <!-- LOGOUT -->
                    <form action="{{ route('pengemudi.logout') }}"
                          method="POST"
                          class="header-logout-form">
                        @csrf

                        <button type="submit"
                                class="header-action logout"
                                title="Logout">

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="M10 17l5-5-5-5"/>
                                <path d="M15 12H3"/>
                                <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                            </svg>
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <div class="container">

        <!-- STATUS AKUN -->
        <div class="status-card">
            <div class="status-title">Status Akun</div>

            <div class="status">
                <div class="status-dot"></div>
                Akun Pengemudi Aktif
            </div>
        </div>

        <!-- RINGKASAN INFORMASI -->
        <div class="section-title">
            Ringkasan Aktivitas
        </div>

        
    
    <div class="summary-grid">

        <!-- KENDARAAN -->
        <div class="summary-card">
            <div class="summary-icon">🚗</div>
            <div class="summary-label">Jumlah Kendaraan</div>
            <div class="summary-number">{{ $jumlahKendaraan }}</div>
            <div class="summary-description">Kendaraan terdaftar</div>
        </div>

        <!-- TOTAL CHARGING -->
        <div class="summary-card">
            <div class="summary-icon">⚡</div>
            <div class="summary-label">Total Charging</div>
            <div class="summary-number">{{ $totalCharging }}</div>
            <div class="summary-description">Sesi charging tercatat</div>
        </div>

        <!-- STATION -->
        <div class="summary-card">
            <div class="summary-icon">📍</div>
            <div class="summary-label">Jumlah Stasiun</div>
            <div class="summary-number">{{ $jumlahStation }}</div>
            <div class="summary-description">Stasiun terdaftar</div>
        </div>

        <!-- CHARGER -->
        <div class="summary-card">
            <div class="summary-icon">🔌</div>
            <div class="summary-label">Jumlah Charger</div>
            <div class="summary-number">{{ $jumlahCharger }}</div>
            <div class="summary-description">Charger terdaftar</div>
        </div>

        <!-- KELUHAN -->
        <div class="summary-card">
            <div class="summary-icon">📩</div>
            <div class="summary-label">Total Keluhan</div>
            <div class="summary-number">{{ $totalKeluhan }}</div>
            <div class="summary-description">Keluhan yang dikirim</div>
        </div>

        <!-- NOTIFIKASI -->
        <div class="summary-card">
            <div class="summary-icon">🔔</div>
            <div class="summary-label">Notifikasi Baru</div>
            <div class="summary-number">{{ $jumlahNotifikasi }}</div>
            <div class="summary-description">Belum dibaca</div>
        </div>
    </div>

        <!-- AKTIVITAS TERAKHIR -->
        <div class="section-title">
            Aktivitas Charging Terakhir
        </div>
        <div class="activity-card">
            @if ($aktivitasTerakhir)
                <div class="activity-heading">
                    <div class="activity-icon">⚡</div>
                    <div>
                        <strong>
                            Sesi Charging #{{ $aktivitasTerakhir->id_sesi }}
                        </strong>

                        <small>
                            {{ \Carbon\Carbon::parse($aktivitasTerakhir->wkt_mulai)->format('d M Y, H:i') }}
                        </small>
                    </div>
                </div>
                <div class="activity-detail">
                    <div class="activity-row">
                        <span>Kendaraan</span>
                        <strong>
                            {{ $aktivitasTerakhir->merk ?? '-' }}
                            {{ $aktivitasTerakhir->model ?? '' }}
                        </strong>
                    </div>
                    <div class="activity-row">
                        <span>Nomor Plat</span>
                        <strong>{{ $aktivitasTerakhir->no_plat ?? '-' }}</strong>
                    </div>
                    <div class="activity-row">
                        <span>Stasiun</span>
                        <strong>{{ $aktivitasTerakhir->nama_st ?? '-' }}</strong>
                    </div>
                    <div class="activity-row">
                        <span>Charger</span>
                        <strong>{{ $aktivitasTerakhir->kd_charger ?? '-' }}</strong>
                    </div>
                    <div class="activity-row">
                        <span>Energi Digunakan</span>
                        <strong>
                            {{ number_format($aktivitasTerakhir->energi_pakai ?? 0, 2, ',', '.') }} kWh
                        </strong>
                    </div>
                    <div class="activity-row">
                        <span>Total Biaya</span>
                        <strong>
                            Rp{{ number_format($aktivitasTerakhir->total_bayar ?? 0, 0, ',', '.') }}
                        </strong>
                    </div>
                    <div class="activity-row">
                        <span>Status Charging</span>
                        <strong>
                            <span class="activity-status {{ $aktivitasTerakhir->status }}">
                                {{ ucfirst($aktivitasTerakhir->status) }}
                            </span>
                        </strong>
                    </div>
                    <div class="activity-row">
                        <span>Status Pembayaran</span>
                        <strong>
                            <span class="activity-status {{ $aktivitasTerakhir->status_byr ?? 'menunggu' }}">
                                {{ ucfirst($aktivitasTerakhir->status_byr ?? 'Belum ada transaksi') }}
                            </span>
                        </strong>
                    </div>
                </div>
                <a href="{{ route('pengemudi.riwayat.index') }}"
                   class="activity-link">
                    Lihat Riwayat Lengkap →
                </a>
            @else
                <div class="empty-activity">
                    <div style="font-size: 30px; margin-bottom: 8px;">⚡</div>
                    <strong>Belum Ada Sesi Charging</strong>
                    <p>
                        Aktivitas charging kamu akan muncul di sini
                        setelah melakukan pengisian daya.
                    </p>
                </div>
            @endif
        </div>

        <!-- INFORMASI TAMBAHAN -->
        <div class="section-title">
            Informasi Lainnya
        </div>
        <div class="info-card">
            <div class="info-row">
                <span>Nama Pengemudi</span>
                <strong>
                    {{ Auth::guard('pengemudi')->user()->nma_user ?? '-' }}
                </strong>
            </div>
            <div class="info-row">
                <span>Status Akun</span>
                <strong style="color: #15803d;">Aktif</strong>
            </div>
            <div class="info-row">
                <span>Notifikasi Belum Dibaca</span>
                <strong>{{ $jumlahNotifikasi }}</strong>
            </div>
            <div class="info-row">
                <span>Riwayat Pengaduan</span>
                <strong>{{ $totalKeluhan }} Keluhan</strong>
            </div>
        </div>
    </div>

    <!-- NAVIGASI BAWAH -->
    @include('pengemudi.partials.bottom-nav')
</body>
</html>
