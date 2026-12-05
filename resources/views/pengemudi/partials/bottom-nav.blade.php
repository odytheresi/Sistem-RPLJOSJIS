<style>
    .bottom-nav {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        background: white;
        display: flex;
        justify-content: space-around;
        align-items: center;
        padding: 10px 4px calc(10px + env(safe-area-inset-bottom));
        box-shadow: 0 -3px 15px rgba(22, 39, 72, 0.08);
        z-index: 9998;
        border-top: 1px solid #e7ecf3;
    }
    .bottom-nav a {
        flex: 1;
        min-width: 0;
        text-decoration: none;
        color: #8390a5;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        font-size: 10px;
        white-space: nowrap;
        padding: 3px 0;
    }
    .bottom-nav .nav-icon {
        font-size: 21px;
    }
    .bottom-nav a.active {
        color: #2f7d59;
        font-weight: bold;
    }
    .bottom-nav a.active .nav-icon {
        background: #e0f1e8;
        padding: 5px 12px;
        border-radius: 12px;
    }
    /* Halaman biasa memberi ruang di bawah. Halaman berbingkai HP (body.in-phone) mengatur sendiri lewat .screen */
    body:not(.in-phone) {
        padding-bottom: 90px !important;
    }
    @media (max-width: 380px) {
        .bottom-nav a {
            font-size: 9px;
        }
        .bottom-nav .nav-icon {
            font-size: 19px;
        }
    }
</style>

<div class="bottom-nav">
    <a href="{{ route('pengemudi.dashboard') }}"
       class="{{ request()->routeIs('pengemudi.dashboard') ? 'active' : '' }}">
        <span class="nav-icon">🏠</span>
        <span>Beranda</span>
    </a>
    <a href="{{ route('pengemudi.charging.index') }}"
       class="{{ request()->routeIs('pengemudi.charging.*', 'pengemudi.pembayaran.*') ? 'active' : '' }}">
        <span class="nav-icon">⚡</span>
        <span>Charging</span>
    </a>
    <a href="{{ route('pengemudi.riwayat.index') }}"
       class="{{ request()->routeIs('pengemudi.riwayat.*') ? 'active' : '' }}">
        <span class="nav-icon">📋</span>
        <span>Riwayat</span>
    </a>
    <!-- <a href="{{ route('pengemudi.profile') }}"
       class="{{ request()->routeIs('pengemudi.profile*') ? 'active' : '' }}">
        <span class="nav-icon">👤</span>
        <span>Profil</span>
    </a> -->
    <a href="{{ route('pengemudi.station.index') }}"
       class="{{ request()->routeIs('pengemudi.station.*') ? 'active' : '' }}">
        <span class="nav-icon">📍</span>
        <span>Station</span>
    </a>
    <a href="{{ route('pengemudi.kendaraan.index') }}"
       class="{{ request()->routeIs('pengemudi.kendaraan.*') ? 'active' : '' }}">
        <span class="nav-icon">🚗</span>
        <span>Kendaraan</span>
    </a>
</div>