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
            'admin' => '/admin/dashboard',
            'operator' => route('operator.dashboard', [], false),
            'pengemudi' => route('pengemudi.dashboard'),
            default => null,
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

    private function gagal(Request $request, string $pesan, int $status = 422)
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $pesan], $status);
        }

        return back()->withErrors(['identifier' => $pesan])->withInput();
    }

    /* =========================================================
     |  LOGIN PROSES
     ========================================================= */
    public function login(Request $request)
    {
        $data = $request->validate([
            'identifier' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::with(['role.hakAkses', 'admin'])
            ->where('identifier', trim($data['identifier']))
            ->first();

        // 1. Akun sedang terkunci
        if ($user && $user->locked_until && now()->lt($user->locked_until)) {
            $sisa = (int) ceil(now()->diffInMinutes($user->locked_until, false));
            Audit_Log::catat('login_gagal', 'Akun terkunci', 'User', (string) $user->id_user, $user->id_user);

            return $this->gagal($request, "Akun terkunci. Coba lagi dalam {$sisa} menit.", 423);
        }

        // 2. Password salah atau user tidak ada
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            if ($user) {
                $user->failed_login++;

                if ($user->failed_login >= config('ev.max_login_gagal')) {
                    $user->locked_until = now()->addMinutes(config('ev.kunci_menit'));
                    $user->failed_login = 0;
                }
                $user->save();
            }

            Audit_Log::catat(
                'login_gagal',
                'Login gagal: '.$data['identifier'],
                'User',
                $user ? (string) $user->id_user : null,
                $user?->id_user
            );

            return $this->gagal($request, 'Identifier atau password salah.', 401);
        }

        // 3. Akun atau role nonaktif
        if ($user->status !== 'aktif' || $user->role?->status !== 'aktif') {
            Audit_Log::catat('login_gagal', 'Akun nonaktif', 'User', (string) $user->id_user, $user->id_user);

            return $this->gagal($request, 'Akun Anda dinonaktifkan. Hubungi admin.', 403);
        }

        // 4. Role harus dikenal sebelum login diproses
        $redirect = $this->urlByRole($user);

        if (! $redirect) {
            Audit_Log::catat('login_gagal', 'Role tidak dikenal', 'User', (string) $user->id_user, $user->id_user);

            return $this->gagal($request, 'Role akun Anda tidak dikenali. Hubungi admin.', 403);
        }

        // 5. Berhasil
        $user->forceFill(['failed_login' => 0, 'locked_until' => null])->save();

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('sesi_terakhir_web_'.$user->getAuthIdentifier(), now()->timestamp);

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
            'token' => $token,
            'user' => $user,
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
