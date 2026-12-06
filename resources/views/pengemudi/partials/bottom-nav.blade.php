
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
        padding: 10px 3px;
        box-shadow: 0 -3px 15px rgba(0,0,0,0.10);
        z-index: 9998;
        border-top: 1px solid #e2e8f0;
    }

    .bottom-nav a {
        flex: 1;
        min-width: 0;
        text-decoration: none;
        color: #64748b;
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
        font-size: 20px;
    }

    .bottom-nav a.active {
        color: #008f72;
        font-weight: bold;
    }

    .bottom-nav a.active .nav-icon {
        background: #ccfbf1;
        padding: 5px 10px;
        border-radius: 12px;
    }

    body {
        padding-bottom: 90px !important;
    }

    @media (max-width: 420px) {
        .bottom-nav a {
            font-size: 9px;
        }

        .bottom-nav .nav-icon {
            font-size: 19px;
        }
    }
</style>

<div class="bottom-nav">

    <!-- BERANDA -->
    <a href="{{ route('pengemudi.dashboard') }}"
       class="{{ request()->routeIs('pengemudi.dashboard') ? 'active' : '' }}">
        <span class="nav-icon">🏠</span>
        <span>Beranda</span>
    </a>

    <!-- CHARGING -->
    <a href="{{ route('pengemudi.charging.index') }}"
       class="{{ request()->routeIs('pengemudi.charging.*', 'pengemudi.pembayaran.*') ? 'active' : '' }}">
        <span class="nav-icon">⚡</span>
        <span>Charging</span>
    </a>

    <!-- RIWAYAT -->
    <a href="{{ route('pengemudi.riwayat.index') }}"
       class="{{ request()->routeIs('pengemudi.riwayat.*') ? 'active' : '' }}">
        <span class="nav-icon">📋</span>
        <span>Riwayat</span>
    </a>

    <!-- KELUHAN -->
    <a href="{{ route('pengemudi.keluhan.index') }}"
       class="{{ request()->routeIs('pengemudi.keluhan.*') ? 'active' : '' }}">
        <span class="nav-icon">📩</span>
        <span>Keluhan</span>
    </a>

    <!-- STATION -->
    <a href="{{ route('pengemudi.station.index') }}"
       class="{{ request()->routeIs('pengemudi.station.*') ? 'active' : '' }}">
        <span class="nav-icon">📍</span>
        <span>Station</span>
    </a>

    <!-- KENDARAAN -->
    <a href="{{ route('pengemudi.kendaraan.index') }}"
       class="{{ request()->routeIs('pengemudi.kendaraan.*') ? 'active' : '' }}">
        <span class="nav-icon">🚗</span>
        <span>Kendaraan</span>
    </a>

</div>
