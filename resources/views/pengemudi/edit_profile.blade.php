<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Edit Profil Pengemudi</title>
    @include('pengemudi.partials.phone-style')
</head>
<body class="in-phone">
<div class="phone">
    <div class="screen">

        <div class="hero hero-center">
            <h2>Edit Profil</h2>
            <p>Perbarui informasi akun pengemudi kamu.</p>
        </div>

        <div class="body">
            <div class="card">

                @if ($errors->any())
                    <div class="alert err">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('pengemudi.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="field">
                        <label for="nma_user">Nama Pengemudi</label>
                        <input type="text" id="nma_user" name="nma_user"
                               value="{{ old('nma_user', $pengemudi->nama_pengemudi) }}" required>
                    </div>

                    <div class="field">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email"
                               value="{{ old('email', $user->identifier) }}" required>
                    </div>

                    <div class="field">
                        <label for="no_hp">Nomor HP</label>
                        <input type="tel" id="no_hp" name="no_hp"
                               value="{{ old('no_hp', $pengemudi->no_hp) }}"
                               minlength="10" maxlength="15"
                               pattern="^(\+62|62|0)8[1-9][0-9]{6,10}$"
                               placeholder="Contoh: 081234567890"
                               oninput="this.value = this.value.replace(/[^0-9+]/g, '')"
                               required>
                    </div>

                    <div class="info">Kosongkan password jika kamu tidak ingin mengganti password.</div>

                    <div class="field">
                        <label for="password">Password Baru</label>
                        <input type="password" id="password" name="password" placeholder="Masukkan password baru">
                    </div>

                    <div class="field">
                        <label for="password_confirmation">Konfirmasi Password Baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru">
                    </div>

                    <div class="btns">
                        <a href="{{ route('pengemudi.profile') }}" class="btn btn-g">Kembali</a>
                        <button type="submit" class="btn btn-p">Simpan Perubahan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    @include('pengemudi.partials.bottom-nav')
</div>
</body>
</html>