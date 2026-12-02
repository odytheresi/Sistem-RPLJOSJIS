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
            padding-bottom: 80px;
        }

        /* HEADER */
        .header {
            background: #3d9e71;
            color: white;
            padding: 35px 30px 55px;
            border-radius: 0 0 25px 25px;
        }
        .header-content {
            max-width: 1200px;
            margin: auto;
        }
        .small-text {
            font-size: 15px;
            opacity: 0.9;
            margin-bottom: 8px;
        }
        .header h1 {
            margin: 0;
            font-size: 32px;
        }

        /* CONTENT */
        .container {
            width: 100%;
            max-width: 1200px;
            margin: -25px auto 0;
            padding: 0 25px;
            position: relative;
        }

        /* STATUS CARD */
        .status-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
        }
        .status-title {
            font-size: 15px;
            color: #6b7280;
            margin-bottom: 10px;
        }
        .status {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: bold;
            font-size: 16px;
        }
        .status-dot {
            width: 12px;
            height: 12px;
            background: #22c55e;
            border-radius: 50%;
        }

        /* MENU */
        .section-title {
            font-size: 23px;
            font-weight: bold;
            margin: 30px 0 18px;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
        .menu-card {
            background: white;
            padding: 25px;
            border-radius: 18px;
            text-decoration: none;
            color: #1f2937;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
            transition: 0.2s;
            display: block;
            min-height: 190px;
        }
        .menu-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.10);
        }

        /* Menyamakan icon Charging dengan menu lainnya */
        .menu-icon,
        .menu-card .icon {
            width: 55px;
            height: 55px;
            background: #ccfbf1;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            margin-bottom: 18px;
        }
        .menu-title,
        .menu-card h3 {
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 10px;
        }
        .menu-description,
        .menu-card p {
            font-size: 15px;
            color: #6b7280;
            line-height: 1.6;
            margin: 0;
        }

        /* RECENT ACTIVITY */
        .activity-card {
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
        }
        .activity {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .activity-icon {
            width: 55px;
            height: 55px;
            background: #f0fdfa;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            flex-shrink: 0;
        }
        .activity-info {
            flex: 1;
        }
        .activity-info strong {
            display: block;
            margin-bottom: 6px;
            font-size: 17px;
        }
        .activity-info span {
            font-size: 14px;
            color: #6b7280;
        }
        .activity-detail {
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px solid #e5e7eb;
            font-size: 15px;
            line-height: 1.9;
        }
        .activity-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 7px;
            font-size: 13px;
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
        .activity-link {
            display: inline-block;
            margin-top: 15px;
            color: #0f766e;
            font-size: 15px;
            font-weight: bold;
            text-decoration: none;
        }
        .activity-link:hover {
            text-decoration: underline;
        }

        /* NOTIFIKASI */
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }
        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }
        .header-action {
            position: relative;
            width: 48px;
            height: 48px;
            background: white;
            color: #166534;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            flex-shrink: 0;
            border: none;
            cursor: pointer;
        }
        .header-action svg {
            width: 25px;
            height: 25px;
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
            min-width: 21px;
            height: 21px;
            padding: 2px 5px;
            font-size: 12px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* RESPONSIVE TABLET */
        @media (max-width: 1000px) {
            container,
            .header-content {
                max-width: 900px;
            }
            .menu-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .menu-card {
                min-height: 170px;
            }
        }

        /* RESPONSIVE MOBILE */
        @media (max-width: 600px) {
            body {
                padding-bottom: 90px;
            }
            .header {
                padding: 25px 18px 45px;
                border-radius: 0 0 20px 20px;
            }
            .header-top {
                align-items: flex-start;
                gap: 10px;
            }
            .small-text {
                font-size: 12px;
            }
            .header h1 {
                font-size: 22px;
            }
            .header-actions {
                gap: 6px;
            }
            .header-action {
                width: 38px;
                height: 38px;
                border-radius: 10px;
            }
            .header-action svg {
                width: 20px;
                height: 20px;
            }
            .notification-badge {
                min-width: 17px;
                height: 17px;
                font-size: 10px;
            }
            .container {
                padding: 0 15px;
                margin-top: -20px;
            }
            .status-card {
                padding: 18px;
                border-radius: 14px;
                margin-bottom: 20px;
            }
            .status-title {
                font-size: 13px;
            }
            .status {
                font-size: 14px;
            }
            .section-title {
                font-size: 19px;
                margin: 25px 0 14px;
            }
            .menu-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }
            .menu-card {
                padding: 18px 15px;
                border-radius: 14px;
                min-height: 160px;
            }
            .menu-icon,
            .menu-card .icon {
                width: 42px;
                height: 42px;
                font-size: 21px;
                border-radius: 11px;
                margin-bottom: 12px;
            }
            .menu-title,
            .menu-card h3 {
                font-size: 15px;
                margin-bottom: 7px;
            }
            .menu-description,
            .menu-card p {
                font-size: 12px;
                line-height: 1.5;
            }
            .activity-card {
                padding: 18px;
                border-radius: 14px;
            }
            .activity {
                gap: 10px;
            }
            .activity-icon {
                width: 42px;
                height: 42px;
                font-size: 20px;
            }
            .activity-info strong {
                font-size: 14px;
            }
            .activity-info span {
                font-size: 12px;
            }
            .activity-detail {
                font-size: 13px;
                line-height: 1.8;
                margin-top: 15px;
                padding-top: 15px;
            }
            .activity-status {
                font-size: 11px;
                padding: 4px 8px;
            }
            .activity-link {
                font-size: 13px;
            }
        }

        /* MOBILE KECIL */
        @media (max-width: 380px) {
            .header h1 {
                font-size: 19px;
            }
            .header-action {
                width: 34px;
                height: 34px;
            }
            .menu-grid {
                grid-template-columns: 1fr;
            }
            .menu-card {
                min-height: auto;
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
                    <h1>SELAMAT DATANG</h1>
                </div>
                <div class="header-actions">
                    <a href="{{ route('pengemudi.notifikasi.index') }}"
                       class="header-action"
                       title="Notifikasi"
                       aria-label="Notifikasi">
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
                    <a href="{{ route('pengemudi.profile') }}"
                       class="header-action"
                       title="Profil"
                       aria-label="Profil">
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
                    <form action="{{ route('pengemudi.logout') }}"
                          method="POST"
                          class="header-logout-form">
                        @csrf
                        <button type="submit"
                                class="header-action logout"
                                title="Logout"
                                aria-label="Logout">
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

    <!-- CONTENT -->
    <div class="container">

        <!-- STATUS -->
        <div class="status-card">
            <div class="status-title">
                Status akun
            </div>
            <div class="status">
                <div class="status-dot"></div>
                Akun Pengemudi Aktif
            </div>
        </div>

        <!-- MENU UTAMA -->
        <div class="section-title">
            Menu Utama
        </div>
        <div class="menu-grid">
            <a href="{{ route('pengemudi.charging.index') }}"
               class="menu-card">
                <div class="icon">⚡</div>
                <h3>Charging</h3>
                <p>
                    Cari dan mulai sesi charging kendaraan.
                </p>
            </a>
            <a href="{{ route('pengemudi.riwayat.index') }}"
               class="menu-card">
                <div class="menu-icon">📋</div>
                <div class="menu-title">Riwayat</div>
                <div class="menu-description">
                    Lihat riwayat transaksi charging.
                </div>
            </a>
            <a href="{{ route('pengemudi.kendaraan.index') }}"
               class="menu-card">
                <div class="menu-icon">🚗</div>
                <h3>Kendaraan Saya</h3>
                <p>
                    Kelola data kendaraan kamu.
                </p>
            </a>
            <a href="{{ route('pengemudi.station.index') }}"
               class="menu-card">
                <div class="menu-icon">📍</div>
                <div class="menu-title">Station</div>
                <div class="menu-description">
                    Lihat informasi stasiun charging.
                </div>
            </a>
            <a href="{{ route('pengemudi.keluhan.index') }}"
               class="menu-card">
                <div class="menu-icon">📩</div>
                <h3>Keluhan</h3>
                <p>
                    Kirim keluhan, pertanyaan, atau minta bantuan kepada Operator.
                </p>
            </a>
        </div>

        <!-- AKTIVITAS TERAKHIR -->
        <div class="section-title">
            Aktivitas Terakhir
        </div>
        <div class="activity-card">
            @if ($aktivitasTerakhir)
                <div class="activity">
                    <div class="activity-icon">
                        ⚡
                    </div>
                    <div class="activity-info">
                        <strong>
                            Sesi Charging #{{ $aktivitasTerakhir->id_sesi }}
                        </strong>
                        <span>
                            {{ \Carbon\Carbon::parse($aktivitasTerakhir->wkt_mulai)->format('d M Y, H:i') }}
                        </span>
                    </div>
                </div>
                <div class="activity-detail">
                    <div>
                        <strong>Kendaraan:</strong>
                        {{ $aktivitasTerakhir->merk }}
                        {{ $aktivitasTerakhir->model }}
                    </div>
                    <div>
                        <strong>Nomor Plat:</strong>
                        {{ $aktivitasTerakhir->no_plat }}
                    </div>
                    <div>
                        <strong>Stasiun:</strong>
                        {{ $aktivitasTerakhir->nama_st ?? '-' }}
                    </div>
                    <div>
                        <strong>Charger:</strong>
                        {{ $aktivitasTerakhir->kd_charger ?? '-' }}
                    </div>
                    <div>
                        <strong>Energi:</strong>
                        {{ number_format($aktivitasTerakhir->energi_pakai ?? 0, 2, ',', '.') }} kWh
                    </div>
                    <div>
                        <strong>Total Biaya:</strong>
                        Rp{{ number_format($aktivitasTerakhir->total_bayar ?? 0, 0, ',', '.') }}
                    </div>
                    <div style="margin-top: 8px;">
                        <strong>Status Charging:</strong>
                        <span class="activity-status {{ $aktivitasTerakhir->status }}">
                            {{ ucfirst($aktivitasTerakhir->status) }}
                        </span>
                    </div>
                    <div style="margin-top: 5px;">
                        <strong>Status Pembayaran:</strong>
                        <span class="activity-status {{ $aktivitasTerakhir->status_byr ?? 'menunggu' }}">
                            {{ ucfirst($aktivitasTerakhir->status_byr ?? 'Belum ada transaksi') }}
                        </span>
                    </div>
                    <a href="{{ route('pengemudi.riwayat.index') }}"
                       class="activity-link">
                        Lihat Riwayat Lengkap →
                    </a>
                </div>
            @else
                <div class="activity">
                    <div class="activity-icon">
                        ⚡
                    </div>
                    <div class="activity-info">
                        <strong>Belum ada sesi charging</strong>
                        <span>
                            Aktivitas charging kamu akan muncul di sini.
                        </span>
                    </div>
                </div>
            @endif
        </div>
    </div>
    <!-- NAVIGASI -->
    @include('pengemudi.partials.bottom-nav')
</body>
</html>
