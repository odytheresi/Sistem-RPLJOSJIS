<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Pengemudi</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .register-container {
            width: 400px;
            max-width: 92%;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        h2 { text-align: center; margin-bottom: 25px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; }
        input {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            width: 100%;
            padding: 11px;
            border: none;
            border-radius: 6px;
            background: #2563eb;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover { background: #1d4ed8; }
        .error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
        }
        .error ul { margin: 0; padding-left: 18px; }
        .success {
            background: #dcfce7;
            color: #166534;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
        }
        .login-link { text-align: center; margin-top: 18px; font-size: 14px; }
        .login-link a { color: #2563eb; text-decoration: none; }
    </style>
</head>

<body>
<div class="register-container">

    <h2>Registrasi Pengemudi</h2>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('pengemudi.register.process') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="nama_pengemudi">Nama Lengkap</label>
            <input type="text" id="nama_pengemudi" name="nama_pengemudi"
                   value="{{ old('nama_pengemudi') }}" maxlength="100" required>
        </div>

        <div class="form-group">
            <label for="identifier">Email</label>
            <input type="email" id="identifier" name="identifier"
                   value="{{ old('identifier') }}" maxlength="50" required>
        </div>

        <div class="form-group">
            <label for="no_hp">Nomor HP</label>
            <input type="text" id="no_hp" name="no_hp"
                   value="{{ old('no_hp') }}" maxlength="20">
        </div>

        <div class="form-group">
            <label for="no_sim">Nomor SIM</label>
            <input type="text" id="no_sim" name="no_sim"
                   value="{{ old('no_sim') }}" maxlength="30">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" minlength="6" required>
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>

        <button type="submit">Daftar</button>
    </form>

    <p class="login-link">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>

</div>
</body>
</html>