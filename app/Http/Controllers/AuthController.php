<?php

namespace App\Http\Controllers;

use App\Models\Audit_Log;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /* =========================================================
     |  LOGIN FORM
     ========================================================= */
    public function showLoginForm()
    {
        // Sudah login? Langsung ke dashboard sesuai role, jangan tampilkan form lagi
        if (auth()->check()) {
            return $this->redirectByRole(auth()->user());
        }

        return view('admin.login');
    }

    /**
     * Tentukan URL tujuan berdasarkan role.
     * Mengembalikan null kalau role tidak dikenal.
     */
    private function urlByRole(User $user): ?string
    {
        return match ($user->role?->nma_role) {
            'admin'     => '/admin/dashboard',
            'operator'  => route('operator.dashboard', [], false),
            'pengemudi' => route('pengemudi.dashboard'),
            default     => null,
        };
    }

    private function redirectByRole(User $user)
    {
        $url = $this->urlByRole($user);

        if ($url) {
            return redirect($url);
        }

        // Role tidak dikenal: WAJIB logout dulu, kalau tidak akan terjadi
        // redirect loop (login -> redirectByRole -> login -> ...)
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login')
            ->withErrors(['identifier' => 'Role akun Anda tidak dikenali. Hubungi admin.']);
    }

    /**
     * Kirim pesan gagal.
     * $kolom = kotak input yang bermasalah (dipakai respons JSON).
     * Untuk form biasa, pesan tetap dikirim lewat key 'identifier'
     * supaya tampil di view login yang sudah ada.
     */
    private function gagal(Request $request, string $pesan, int $status = 422, array $kolom = ['identifier'])
    {
        if ($request->expectsJson()) {
            $errors = [];
            foreach ($kolom as $k) {
                $errors[$k] = [$pesan];
            }

            return response()->json(['message' => $pesan, 'errors' => $errors], $status);
        }

        return back()->withErrors(['identifier' => $pesan])->withInput($request->only('identifier'));
    }

    /* =========================================================
     |  LOGIN PROSES
     ========================================================= */
    public function login(Request $request)
    {
        $data = $request->validate([
            'identifier' => 'required|string',
            'password'   => 'required|string',
        ], [
            'identifier.required' => 'Identifier wajib diisi.',
            'identifier.string'   => 'Identifier tidak valid.',
            'password.required'   => 'Password wajib diisi.',
            'password.string'     => 'Password tidak valid.',
        ]);

        $user = User::with(['role.hakAkses', 'admin'])
            ->where('identifier', trim($data['identifier']))
            ->first();

        // 1. Akun sedang terkunci
        if ($user && $user->locked_until && now()->lt($user->locked_until)) {
            $sisa = max(1, (int) ceil(now()->diffInMinutes($user->locked_until, false)));
            Audit_Log::catat('login_gagal', 'Akun terkunci', 'User', (string) $user->id_user, $user->id_user);

            return $this->gagal($request, "Akun terkunci karena terlalu banyak percobaan. Coba lagi dalam {$sisa} menit.", 423, ['identifier', 'password']);
        }

        // 2. Identifier tidak ditemukan
        if (! $user) {
            Audit_Log::catat('login_gagal', 'Login gagal: ' . $data['identifier'], 'User', null, null);

            return $this->gagal($request, 'Identifier tidak terdaftar.', 401, ['identifier']);
        }

        // 3. Identifier benar, password salah
        if (! Hash::check($data['password'], $user->password)) {
            $user->failed_login++;
            $maks = (int) config('ev.max_login_gagal');
            $pesan = 'Password salah.';

            if ($maks > 0 && $user->failed_login >= $maks) {
                $menit = (int) config('ev.kunci_menit');
                $user->locked_until = now()->addMinutes($menit);
                $user->failed_login = 0;
                $pesan = "Password salah. Akun dikunci selama {$menit} menit.";
            } elseif ($maks > 0) {
                $sisaPercobaan = $maks - $user->failed_login;
                $pesan = "Password salah. Sisa percobaan: {$sisaPercobaan}.";
            }
            $user->save();

            Audit_Log::catat('login_gagal', 'Login gagal: ' . $data['identifier'], 'User', (string) $user->id_user, $user->id_user);

            return $this->gagal($request, $pesan, 401, ['password']);
        }

        // 4. Akun atau role nonaktif
        if ($user->status !== 'aktif' || $user->role?->status !== 'aktif') {
            Audit_Log::catat('login_gagal', 'Akun nonaktif', 'User', (string) $user->id_user, $user->id_user);

            return $this->gagal($request, 'Akun Anda dinonaktifkan. Hubungi admin.', 403);
        }

        // 5. Role harus dikenal sebelum login diproses
        $redirect = $this->urlByRole($user);

        if (! $redirect) {
            Audit_Log::catat('login_gagal', 'Role tidak dikenal', 'User', (string) $user->id_user, $user->id_user);

            return $this->gagal($request, 'Role akun Anda tidak dikenali. Hubungi admin.', 403);
        }

        // 6. Berhasil
        $user->forceFill(['failed_login' => 0, 'locked_until' => null])->save();

        Auth::login($user);
        $request->session()->regenerate();

        Audit_Log::catat('login', null, 'User', (string) $user->id_user, $user->id_user);

        if (! $request->expectsJson()) {
            return redirect($redirect);
        }

        // Token hanya untuk admin (dipakai admin.js memanggil /api/...)
        $token = null;
        if ($user->role->nma_role === 'admin') {
            $user->tokens()->delete();
            $token = $user->createToken('admin', ['*'], now()->addMinutes(config('ev.timeout_menit')))->plainTextToken;
        }

        return response()->json([
            'token'    => $token,
            'user'     => $user,
            'redirect' => $redirect,
        ]);
    }

    /* =========================================================
     |  LOGOUT
     ========================================================= */
    public function logout(Request $request)
    {
        $user = Auth::user();

        if ($user) {
            Audit_Log::catat('logout', null, 'User', (string) $user->id_user, $user->id_user);
            $user->tokens()->delete();
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}