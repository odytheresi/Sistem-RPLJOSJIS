<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Audit_Log;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class AdminAuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'identifier' => 'required|string',
            'password'   => 'required|string',
        ]);

        // Batasi percobaan gagal: 10 kali per menit per IP
        $kunciLimit = 'login-admin|' . $request->ip();

        if (RateLimiter::tooManyAttempts($kunciLimit, 10)) {
            $detik = RateLimiter::availableIn($kunciLimit);

            return response()->json([
                'message' => "Terlalu banyak percobaan. Coba lagi dalam {$detik} detik.",
            ], 429);
        }

        $user = User::with(['role.hakAkses', 'admin'])
            ->where('identifier', $data['identifier'])
            ->first();

        // 1. Akun sedang terkunci
        if ($user && $user->locked_until && now()->lt($user->locked_until)) {
            $sisa = (int) ceil(now()->diffInMinutes($user->locked_until, false));
            Audit_Log::catat('login_gagal', 'Akun terkunci', 'User', (string) $user->id_user, $user->id_user);

            return response()->json([
                'message' => "Akun terkunci. Coba lagi dalam {$sisa} menit.",
            ], 423);
        }

        // 2. ID pengguna tidak ditemukan
        if (! $user) {
            RateLimiter::hit($kunciLimit, 60);
            Audit_Log::catat('login_gagal', 'Login gagal: ' . $data['identifier'], 'User', null, null);

            // Apakah kata sandinya cocok dengan salah satu akun admin?
            $sandiCocok = User::has('admin')->pluck('password')
                ->contains(fn ($hash) => Hash::check($data['password'], $hash));

            if ($sandiCocok) {
                return $this->gagalLogin('ID pengguna salah.', ['identifier']);
            }

            return $this->gagalLogin('ID pengguna atau kata sandi salah.', ['identifier', 'password']);
        }

        // 3. ID benar, kata sandi salah
        if (! Hash::check($data['password'], $user->password)) {
            RateLimiter::hit($kunciLimit, 60);
            $user->failed_login++;

            if ($user->failed_login >= config('ev.max_login_gagal')) {
                $user->locked_until = now()->addMinutes(config('ev.kunci_menit'));
                $user->failed_login = 0;
            }
            $user->save();

            Audit_Log::catat('login_gagal', 'Login gagal: ' . $data['identifier'], 'User', (string) $user->id_user, $user->id_user);

            return $this->gagalLogin('Kata sandi salah.', ['password']);
        }

        // 4. Akun/role nonaktif atau bukan admin
        if ($user->status !== 'aktif' || $user->role?->status !== 'aktif') {
            Audit_Log::catat('login_gagal', 'Akun nonaktif', 'User', (string) $user->id_user, $user->id_user);
            return response()->json(['message' => 'Akun Anda dinonaktifkan. Hubungi admin.'], 403);
        }

        if (! $user->admin) {
            Audit_Log::catat('login_gagal', 'Bukan akun admin', 'User', (string) $user->id_user, $user->id_user);
            return response()->json(['message' => 'Akun ini bukan akun admin.'], 403);
        }

        // 5. Berhasil
        RateLimiter::clear($kunciLimit);
        $user->forceFill(['failed_login' => 0, 'locked_until' => null])->save();
        $user->tokens()->delete(); // hapus token lama

        Audit_Log::catat('login', null, 'User', (string) $user->id_user, $user->id_user);

        return response()->json([
            // Batas maksimal sesi 8 jam; batas tidak aktif 15 menit diatur SesiAktif
            'token' => $user->createToken('admin', ['*'], now()->addHours(8))->plainTextToken,
            'user'  => $user,
        ]);
    }

    // Kirim pesan beserta kotak input mana yang harus merah
    private function gagalLogin(string $pesan, array $kolom): JsonResponse
    {
        $errors = [];
        foreach ($kolom as $k) {
            $errors[$k] = [$pesan];
        }

        return response()->json(['message' => $pesan, 'errors' => $errors], 401);
    }

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();

        Audit_Log::catat('logout', null, 'User', (string) $user->id_user, $user->id_user);

        // Hapus semua token API. Session web dihapus oleh route /admin/keluar
        // yang dipanggil admin.js setelah request ini selesai.
        $user->tokens()->delete();

        return response()->json(['message' => 'Logout berhasil.']);
    }
}