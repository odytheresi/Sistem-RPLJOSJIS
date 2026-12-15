<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login | EV Charging</title>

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
            padding: 48px 24px calc(32px + env(safe-area-inset-bottom));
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
                padding: 76px 28px 48px;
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
            width: 64px;
            height: 64px;
            margin: 0 auto 18px;
            border-radius: 20px;
            background: linear-gradient(160deg, var(--navy), var(--navy-2));
            color: var(--yellow);
            display: grid;
            place-items: center;
            font-size: 32px;
            box-shadow: 0 10px 24px rgba(19, 57, 104, .30);
        }
        .title { text-align: center; font-size: 26px; font-weight: 800; margin: 0 0 6px; }
        .subtitle { text-align: center; font-size: 14px; color: var(--muted); margin: 0 0 26px; }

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
        .btn-main:disabled { opacity: .7; cursor: not-allowed; }

        .btn-outline {
            display: block;
            height: 48px;
            line-height: 45px;
            text-align: center;
            text-decoration: none;
            border: 1.5px solid var(--green);
            border-radius: 999px;
            color: var(--green);
            font-weight: 700;
            font-size: 14px;
            transition: background .2s, color .2s;
        }
        .btn-outline:hover { background: var(--green); color: #fff; }

        .alert {
            display: flex; gap: 8px; align-items: flex-start;
            padding: 12px 14px; margin-bottom: 16px;
            border-radius: 16px; font-size: 13px;
        }
        .alert.hidden { display: none; }
        .alert-error { background: rgba(225, 147, 44, .15); border: 1px solid var(--orange); color: #8a5513; }
        .alert-success { background: rgba(61, 158, 113, .15); border: 1px solid var(--green); color: #1f5a40; }

        .spinner {
            display: inline-block; width: 16px; height: 16px; margin-right: 8px;
            border: 2px solid rgba(255, 255, 255, .4); border-top-color: #fff;
            border-radius: 50%; vertical-align: -3px; animation: spin .7s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        .register-box { text-align: center; margin-top: 26px; }
        .register-box p { margin: 0 0 10px; font-size: 13px; color: var(--muted); }
        .foot { text-align: center; margin-top: 22px; font-size: 12px; color: var(--muted); line-height: 1.7; }
    </style>
</head>

<body>
<div class="phone">

    <div class="brand"><i class="bi bi-lightning-charge-fill"></i></div>
    <h1 class="title">Selamat Datang 👋</h1>
    <p class="subtitle">Silakan masuk untuk melanjutkan</p>

    {{-- Pesan sukses setelah daftar sebagai pengemudi --}}
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            <i class="bi bi-check-circle-fill"></i><span>{{ session('success') }}</span>
        </div>
    @endif

    @if (request()->query('sesi') === 'berakhir')
        <div class="alert alert-error" role="alert">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span>Sesi berakhir karena tidak aktif. Silakan login kembali.</span>
        </div>
    @elseif ($errors->any())
        <div class="alert alert-error" role="alert">
            <i class="bi bi-exclamation-circle-fill"></i><span>{{ $errors->first() }}</span>
        </div>
    @endif

    <div id="errorMessage" class="alert alert-error hidden" role="alert">
        <i class="bi bi-exclamation-circle-fill"></i><span id="errorText"></span>
    </div>

    <form id="loginForm">
        <div class="field">
            <label for="username" class="sr-only">Username / Email</label>
            <i class="bi bi-person ico"></i>
            <input type="text" id="username" name="username"
                   placeholder="Username atau email" autocomplete="username" required>
        </div>

        <div class="field">
            <label for="password" class="sr-only">Password</label>
            <i class="bi bi-lock ico"></i>
            <input type="password" id="password" name="password"
                   placeholder="Password" autocomplete="current-password" required>
            <button type="button" class="toggle" id="togglePassword" aria-label="Tampilkan password">
                <i class="bi bi-eye" id="passwordIcon"></i>
            </button>
        </div>

        <button type="submit" id="loginButton" class="btn-main">
            <i class="bi bi-box-arrow-in-right" style="margin-right:8px"></i>Masuk
        </button>
    </form>

    <div class="register-box">
        <p>Belum punya akun?</p>
        <a href="{{ route('pengemudi.register') }}" class="btn-outline">
            <i class="bi bi-person-plus" style="margin-right:6px"></i>Daftar sebagai Pengemudi
        </a>
    </div>

    <div class="foot">
        <i class="bi bi-shield-lock"></i> EV Charging Management System<br>
        © 2026 EV Charging
    </div>

</div>

<script>
    const loginForm = document.getElementById('loginForm');
    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');
    const loginButton = document.getElementById('loginButton');
    const errorMessage = document.getElementById('errorMessage');
    const errorText = document.getElementById('errorText');
    const togglePassword = document.getElementById('togglePassword');
    const passwordIcon = document.getElementById('passwordIcon');

    togglePassword.addEventListener('click', function () {
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            passwordIcon.classList.remove('bi-eye');
            passwordIcon.classList.add('bi-eye-slash');
        } else {
            passwordInput.type = 'password';
            passwordIcon.classList.remove('bi-eye-slash');
            passwordIcon.classList.add('bi-eye');
        }
    });

    function resetLoginButton() {
        loginButton.disabled = false;
        loginButton.innerHTML = '<i class="bi bi-box-arrow-in-right" style="margin-right:8px"></i>Masuk';
    }

    loginForm.addEventListener('submit', async function (event) {
        event.preventDefault();
        errorMessage.classList.add('hidden');

        const username = usernameInput.value.trim();
        const password = passwordInput.value;

        loginButton.disabled = true;
        loginButton.innerHTML = '<span class="spinner"></span>Memproses...';

        try {
            // Kirim ke /login (web) dengan CSRF token; tujuan redirect ditentukan server
            const response = await fetch('/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                // AuthController membaca field "identifier"
                body: JSON.stringify({ identifier: username, password: password })
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Username atau password salah.');
            }

            // Token hanya ada untuk admin; operator dan pengemudi memakai sesi web
            if (data.token) {
                localStorage.setItem('token', data.token);
            } else {
                localStorage.removeItem('token');
            }
            localStorage.setItem('user', JSON.stringify(data.user));

            window.location.href = data.redirect;

        } catch (error) {
            errorText.textContent = error.message;
            errorMessage.classList.remove('hidden');
            resetLoginButton();
        }
    });
</script>
</body>
</html>