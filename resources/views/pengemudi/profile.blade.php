<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Profil Pengemudi</title>
    @include('pengemudi.partials.phone-style')
</head>
<body class="in-phone">
<div class="phone">
    <div class="screen">

        <div class="hero hero-center">
            <div class="avatar">{{ mb_strtoupper(mb_substr((string) $pengemudi->nma_user, 0, 1)) }}</div>
            <h2>Profil Pengemudi</h2>
            <p>Sistem Manajemen Charging EV</p>
        </div>

        <div class="body">

            {{-- Notifikasi berhasil --}}
            @if (session('success'))
                <div class="alert ok">{{ session('success') }}</div>
            @endif

            {{-- Notifikasi gagal --}}
            @if (session('error'))
                <div class="alert err">{{ session('error') }}</div>
            @endif

            <div class="card">
                <div class="row"><span>Nama Lengkap</span><b>{{ $pengemudi->nma_user }}</b></div>
                <div class="row"><span>Email</span><b>{{ $pengemudi->email }}</b></div>
                <div class="row"><span>Nomor HP</span><b>{{ $pengemudi->no_hp }}</b></div>
                <div class="row">
                    <span>Status Akun</span>
                    <span class="badge {{ strtolower((string) $pengemudi->status) }}">{{ $pengemudi->status }}</span>
                </div>
            </div>

            <div class="btns" style="flex-direction:column">
                <a href="{{ route('pengemudi.profile.edit') }}" class="btn btn-p">Edit Profil</a>
                <a href="{{ route('pengemudi.dashboard') }}" class="btn btn-g">Kembali ke Beranda</a>
            </div>

        </div>
    </div>

    @include('pengemudi.partials.bottom-nav')
</div>
</body>
</html>