<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Registrasi Pengemudi | EV Charging</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        /* Palet: Persimmon #E1932C | Cornsilk #F0DF87 / #FBF6DC | Glacier #A0CED9 | Malachite #3D9E71 | Deep Atlantic #133968 */
        :root {
            --navy: #133968;
            --navy-2: #1c4a82;
            --green: #3D9E71;
            --orange: #E1932C;
            --yellow: #F0DF87;
            --cream: #FBF6DC;
            --glacier: #A0CED9;
            --muted: #5d7391;
        }
        * { box-sizing: border-box; }
        html, body { margin: 0; }
        body {
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif;
            background: var(--cream);
            color: var(--navy);
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* ===== Default: tampilan HP (layar penuh) ===== */
        .phone {
            width: 100%;
            min-height: 100vh;
            min-height: 100dvh;
            background: #fff;
            padding: 40px 24px calc(32px + env(safe-area-inset-bottom));
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* ===== Layar lebar (laptop): tampil seperti bingkai HP ===== */
        @media (min-width: 600px) {
            body {
                padding: 32px 16px;
                background:
                    radial-gradient(circle at 15% 20%, rgba(160, 206, 217, .45), transparent 45%),
                    radial-gradient(circle at 85% 80%, rgba(240, 223, 135, .55), transparent 45%),
                    var(--cream);
            }
            .phone {
                width: 390px;
                min-height: 780px;
                border-radius: 44px;
                padding: 72px 28px 48px;
                box-shadow: 0 30px 60px rgba(19, 57, 104, .20), 0 0 0 1px rgba(19, 57, 104, .06);
            }
            /* Poni / notch */
            .phone::before {
                content: "";
                position: absolute;
                top: 14px;
                left: 50%;
                width: 110px;
                height: 30px;
                border-radius: 20px;
                background: #0f1b2d;
                transform: translateX(-50%);
            }
            /* Garis home di bawah */
            .phone::after {
                content: "";
                position: absolute;
                bottom: 12px;
                left: 50%;
                width: 120px;
                height: 5px;
                border-radius: 3px;
                background: var(--navy);
                opacity: .85;
                transform: translateX(-50%);
            }
        }

        /* ===== Isi ===== */
        .brand {
            width: 56px;
            height: 56px;
            margin: 0 auto 14px;
            border-radius: 18px;
            background: linear-gradient(160deg, var(--navy), var(--navy-2));
            color: var(--yellow);
            display: grid;
            place-items: center;
            font-size: 28px;
            box-shadow: 0 10px 24px rgba(19, 57, 104, .30);
        }
        .title { text-align: center; font-size: 24px; font-weight: 800; margin: 0 0 6px; }
        .subtitle { text-align: center; font-size: 14px; color: var(--muted); margin: 0 0 22px; }

        .sr-only {
            position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px;
            overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0;
        }

        .field { position: relative; margin-bottom: 14px; }
        .field .ico {
            position: absolute; left: 18px; top: 50%; transform: translateY(-50%);
            color: var(--navy); opacity: .7; font-size: 16px; pointer-events: none;
        }
        .field input {
            width: 100%;
            height: 52px;
            padding: 0 48px 0 46px;
            border: 1.5px solid rgba(19, 57, 104, .08);
            border-radius: 999px;
            background: #fff;
            box-shadow: 0 6px 18px rgba(19, 57, 104, .10);
            font-size: 14px;
            color: var(--navy);
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }
        .field input::placeholder { color: #8da0b8; }
        .field input:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 4px rgba(61, 158, 113, .18);
        }
        .field .toggle {
            position: absolute; right: 8px; top: 50%; transform: translateY(-50%);
            width: 38px; height: 38px; border: 0; border-radius: 50%;
            background: transparent; color: var(--navy); cursor: pointer; font-size: 16px;
        }
        .field .toggle:hover { background: rgba(19, 57, 104, .08); }

        .btn-main {
            width: 100%;
            height: 52px;
            margin-top: 8px;
            border: 0;
            border-radius: 999px;
            background: var(--green);
            color: #fff;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 22px rgba(61, 158, 113, .35);
            transition: background .2s, transform .2s;
        }
        .btn-main:hover { background: var(--navy); }
        .btn-main:active { transform: scale(.98); }

        .alert {
            padding: 12px 14px; margin-bottom: 16px;
            border-radius: 16px; font-size: 13px;
        }
        .alert-error { background: rgba(225, 147, 44, .15); border: 1px solid var(--orange); color: #8a5513; }
        .alert-error ul { margin: 0; padding-left: 18px; }
        .alert-success { background: rgba(61, 158, 113, .15); border: 1px solid var(--green); color: #1f5a40; }

        .login-link { text-align: center; margin: 22px 0 0; font-size: 13px; color: var(--muted); }
        .login-link a { color: var(--green); font-weight: 700; text-decoration: none; }
        .login-link a:hover { color: var(--navy); }
    </style>
</head>

<body>
<div class="phone">

    <div class="brand"><i class="bi bi-lightning-charge-fill"></i></div>
    <h1 class="title">Registrasi Pengemudi</h1>
    <p class="subtitle">Buat akun untuk mulai charging</p>

    @if ($errors->any())
        <div class="alert alert-error" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <form action="{{ route('pengemudi.register.process') }}" method="POST">
        @csrf

        <div class="field">
            <label for="nama_pengemudi" class="sr-only">Nama Lengkap</label>
            <i class="bi bi-person ico"></i>
            <input type="text" id="nama_pengemudi" name="nama_pengemudi"
                   value="{{ old('nama_pengemudi') }}" maxlength="100"
                   placeholder="Nama lengkap" autocomplete="name" required>
        </div>

        <div class="field">
            <label for="identifier" class="sr-only">Email</label>
            <i class="bi bi-envelope ico"></i>
            <input type="email" id="identifier" name="identifier"
                   value="{{ old('identifier') }}" maxlength="50"
                   placeholder="Email" autocomplete="email" required>
        </div>

        <div class="field">
            <label for="no_hp" class="sr-only">Nomor HP</label>
            <i class="bi bi-telephone ico"></i>
            <input type="text" id="no_hp" name="no_hp"
                   value="{{ old('no_hp') }}" maxlength="20"
                   placeholder="Nomor HP" inputmode="tel" autocomplete="tel">
        </div>

        <div class="field">
            <label for="no_sim" class="sr-only">Nomor SIM</label>
            <i class="bi bi-person-vcard ico"></i>
            <input type="text" id="no_sim" name="no_sim"
                   value="{{ old('no_sim') }}" maxlength="30"
                   placeholder="Nomor SIM">
        </div>

        <div class="field">
            <label for="password" class="sr-only">Password</label>
            <i class="bi bi-lock ico"></i>
            <input type="password" id="password" name="password" minlength="6"
                   placeholder="Password (min. 6 karakter)" autocomplete="new-password" required>
            <button type="button" class="toggle" data-target="password" aria-label="Tampilkan password">
                <i class="bi bi-eye"></i>
            </button>
        </div>

        <div class="field">
            <label for="password_confirmation" class="sr-only">Konfirmasi Password</label>
            <i class="bi bi-lock-fill ico"></i>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   placeholder="Konfirmasi password" autocomplete="new-password" required>
            <button type="button" class="toggle" data-target="password_confirmation" aria-label="Tampilkan password">
                <i class="bi bi-eye"></i>
            </button>
        </div>

        <button type="submit" class="btn-main">Daftar</button>
    </form>

    <p class="login-link">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>

</div>

<script>
    // Tombol mata untuk menampilkan / menyembunyikan password
    document.querySelectorAll('.toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const input = document.getElementById(btn.dataset.target);
            const icon = btn.querySelector('i');
            const tampil = input.type === 'password';
            input.type = tampil ? 'text' : 'password';
            icon.classList.toggle('bi-eye', !tampil);
            icon.classList.toggle('bi-eye-slash', tampil);
        });
    });
</script>
</body>
</html>