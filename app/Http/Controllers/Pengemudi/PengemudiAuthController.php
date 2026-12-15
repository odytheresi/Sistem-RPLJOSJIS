<?php

namespace App\Http\Controllers\Pengemudi;

use App\Http\Controllers\Controller;
use App\Models\Audit_Log;
use App\Models\Pengemudi;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Daftar, profil, dan logout pengemudi.
 *
 * LOGIN tidak ada di sini: POST /pengemudi/login diarahkan ke AuthController::login
 * milik main, supaya lockout, audit log, dan cek status akun sama dengan admin/operator.
 *
 * Identifier pengemudi = email (huruf kecil, maksimal 50 karakter sesuai kolom user.identifier).
 */
class PengemudiAuthController extends Controller
{
    public function showLogin()
    {
        return view('pengemudi.login');
    }

    public function showRegister()
    {
        return view('pengemudi.register');
    }

    // ======================= DAFTAR =======================
    public function register(Request $request)
    {
        $this->samakanNamaInput($request);

        $aturanPassword = ['required', 'string', 'min:6'];
        if ($request->filled('password_confirmation')) {
            $aturanPassword[] = 'confirmed';
        }

        $data = $request->validate([
            'nama_pengemudi' => 'required|string|max:100',
            'identifier'     => 'required|email|max:50|unique:user,identifier',
            'no_hp' => [
                'required',
                'string',
                'max:20',
                'regex:/^(?:0|62|\+62)8[1-9][0-9]{7,10}$/'
            ],
            'no_sim'         => 'nullable|string|max:30',
            'password'       => $aturanPassword,
        ], [
            'identifier.unique'    => 'Email sudah terdaftar.',
            'identifier.email'     => 'Format email tidak valid.',
            'identifier.max'       => 'Email maksimal 50 karakter.',
            'password.min'         => 'Password minimal 6 karakter.',
            'password.confirmed'   => 'Konfirmasi password tidak cocok.',
            'nama_pengemudi.required' => 'Nama wajib diisi.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.regex' => 'Nomor HP tidak valid. Contoh: 081234567890.',
        ]);

        $role = Role::where('nma_role', 'pengemudi')->first();

        if (! $role) {
            return back()
                ->withErrors(['identifier' => 'Role pengemudi belum tersedia. Hubungi admin.'])
                ->withInput();
        }

        // Dua tabel diisi dalam satu transaksi: kalau salah satu gagal, keduanya dibatalkan.
        DB::transaction(function () use ($data, $role) {
            $user = new User();
            $user->forceFill([
                'id_role'      => $role->id_role,
                'identifier'   => $data['identifier'],
                'password'     => $data['password'], // di-hash otomatis oleh cast 'hashed' di model User
                'status'       => 'aktif',
                'failed_login' => 0,
                'created_at'   => now(),
            ])->save();

            DB::table('pengemudi')->insert([
                'user_id' => $user->id_user,
                'id_role' => $role->id_role,
                'nma_user' => $data['nama_pengemudi'],
                'no_hp' => $data['no_hp'],
                'no_sim' => $data['no_sim'] ?? null,
                'email' => $data['identifier'],
                'pass' => $user->password,
                'status' => 'aktif',
            ]);
        });

        return redirect()
            ->route('login')
            ->with('success', 'Registrasi berhasil. Silakan login.');
    }

    // ======================= PROFIL =======================
    public function profile()
    {
        $user      = Auth::user();
        $pengemudi = $this->pengemudiLogin();

        return view('pengemudi.profile', compact('user', 'pengemudi'));
    }

    public function editProfile()
    {
        $user      = Auth::user();
        $pengemudi = $this->pengemudiLogin();

        return view('pengemudi.edit_profile', compact('user', 'pengemudi'));
    }

    public function updateProfile(Request $request)
    {
        $this->samakanNamaInput($request);

        $user      = Auth::user();
        $pengemudi = $this->pengemudiLogin();

        $data = $request->validate([
            'nama_pengemudi' => 'required|string|max:100',
            'identifier'     => [
                'sometimes', 'required', 'email', 'max:50',
                Rule::unique('user', 'identifier')->ignore($user->id_user, 'id_user'),
            ],
            'no_hp' => [
                'required',
                'string',
                'max:20',
                'regex:/^(?:08[1-9][0-9]{7,10}|\+?628[1-9][0-9]{7,10})$/',
            ],
            'no_sim'   => 'nullable|string|max:30',
            'password' => 'nullable|string|min:6',
        ], [
            'identifier.unique' => 'Email sudah dipakai akun lain.',
            'password.min'      => 'Password minimal 6 karakter.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.regex' => 'Format nomor HP tidak valid. Contoh: 081234567890.',
        ]);

        DB::transaction(function () use ($user, $pengemudi, $data) {
            if (isset($data['identifier'])) {
                $user->identifier = $data['identifier'];
            }

            if (! empty($data['password'])) {
                $user->password = $data['password']; // di-hash otomatis oleh cast
            }

            $user->save();

            $pengemudi->update([
                'nma_user' => $data['nama_pengemudi'],
                'no_hp'    => $data['no_hp'] ?? null,
                'no_sim'   => array_key_exists('no_sim', $data)
                    ? $data['no_sim']
                    : $pengemudi->no_sim,
            ]);
        });

        return redirect()
            ->route('pengemudi.profile')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    // ======================= LOGOUT =======================
    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            Audit_Log::catat('logout', null, 'User', (string) $user->id_user, $user->id_user);
        }
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
    // ======================= BANTUAN =======================
    private function pengemudiLogin(): Pengemudi
    {
        $pengemudi = Auth::user()?->pengemudi;

        abort_unless($pengemudi, 403, 'Data pengemudi tidak ditemukan untuk akun ini.');

        return $pengemudi;
    }

    /**
     * Menerima nama input lama dari form teman (email, nma_user, pass, pass_confirmation)
     * sambil menunggu view diganti ke nama baru. Hapus method ini kalau view sudah diubah.
     */
    private function samakanNamaInput(Request $request): void
    {
        $peta = [
            'identifier'            => 'email',
            'nama_pengemudi'        => 'nma_user',
            'password'              => 'pass',
            'password_confirmation' => 'pass_confirmation',
        ];

        foreach ($peta as $baru => $lama) {
            if (! $request->has($baru) && $request->has($lama)) {
                $request->merge([$baru => $request->input($lama)]);
            }
        }

        if ($request->has('identifier')) {
            $request->merge(['identifier' => strtolower(trim((string) $request->input('identifier')))]);
        }
    }
}