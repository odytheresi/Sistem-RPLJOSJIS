<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pengemudi</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #3d9e71;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }
        /* Card Login */
        .login-container {
            width: 100%;
            max-width: 500px;
            background: white;
            padding: 45px 40px;
            border-radius: 22px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.10);
        }
        /* Logo */
        .logo {
            width: 78px;
            height: 78px;
            margin: 0 auto 22px;
            border-radius: 20px;
            background: #ccfbf1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
        }
        /* Judul */
        h2 {
            text-align: center;
            margin: 0;
            color: #111827;
            font-size: 30px;
        }
        /* Subjudul */
        .subtitle {
            text-align: center;
            color: #6b7280;
            font-size: 16px;
            margin: 10px 0 32px;
        }
        /* Form */
        .form-group {
            margin-bottom: 23px;
        }
        label {
            display: block;
            margin-bottom: 9px;
            font-weight: bold;
            font-size: 16px;
            color: #374151;
        }
        input {
            width: 100%;
            padding: 16px;
            border: 1px solid #d1d5db;
            border-radius: 11px;
            font-size: 16px;
            outline: none;
        }
        input:focus {
            border-color: #0f766e;
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.1);
        }
        /* Tombol Login */
        button {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 11px;
            background: #0f766e;
            color: white;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 5px;
            transition: 0.2s;
        }
        button:hover {
            background: #115e59;
        }
        /* Error */
        .error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 15px;
            border-radius: 11px;
            margin-bottom: 22px;
            font-size: 15px;
        }
        .error ul {
            margin: 0;
            padding-left: 20px;
        }
        /* Link Daftar */
        .register-link {
            text-align: center;
            margin-top: 25px;
            color: #6b7280;
            font-size: 15px;
        }
        .register-link a {
            color: #0f766e;
            text-decoration: none;
            font-weight: bold;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
        /* Tablet */
        @media (max-width: 768px) {
            .login-container {
                max-width: 460px;
                padding: 38px 32px;
            }
            h2 {
                font-size: 27px;
            }
            .subtitle {
                font-size: 15px;
            }
        }
        /* Mobile */
        @media (max-width: 480px) {
            body {
                padding: 16px;
            }
            .login-container {
                max-width: 100%;
                padding: 30px 23px;
                border-radius: 18px;
            }
            .logo {
                width: 65px;
                height: 65px;
                font-size: 32px;
                margin-bottom: 18px;
            }
            h2 {
                font-size: 24px;
            }
            .subtitle {
                font-size: 14px;
                margin: 8px 0 25px;
            }
            label {
                font-size: 14px;
            }
            input {
                padding: 14px;
                font-size: 16px;
            }
            button {
                padding: 14px;
                font-size: 16px;
            }
            .register-link {
                font-size: 14px;
                margin-top: 20px;
            }
        }
    </style>
</head>
<body>
<div class="login-container">
    <div class="logo">
        ⚡
    </div>
    <h2>Login Pengemudi</h2>
    <div class="subtitle">
        Sistem Manajemen Charging EV
    </div>
    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('pengemudi.login.process') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="nma_user">
                Nama Pengemudi
            </label>
            <input
                type="text"
                id="nma_user"
                name="nma_user"
                value="{{ old('nma_user') }}"
                placeholder="Masukkan nama pengemudi"
                required
                autofocus
            >
        </div>
        <div class="form-group">
            <label for="password">
                Password
            </label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Masukkan password"
                required
            >
        </div>
        <button type="submit">
            Login
        </button>
    </form>
    <div class="register-link">
        Belum punya akun?
        <a href="{{ route('pengemudi.register') }}">
            Daftar di sini
        </a>
    </div>
</div>
</body>
</html>