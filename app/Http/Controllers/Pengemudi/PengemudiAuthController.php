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

class PengemudiAuthController extends Controller
{
    private const ATURAN_NO_HP = [
        'string',
        'min:10',
        'max:15',
        'regex:/^(\+62|62|0)8[1-9][0-9]{6,10}$/',
    ];

    private const PESAN_NO_HP = [
        'no_hp.required' => 'Nomor HP wajib diisi.',
        'no_hp.min'      => 'Nomor HP minimal 10 digit.',
        'no_hp.max'      => 'Nomor HP maksimal 15 digit.',
        'no_hp.regex'    => 'Format Nomor HP tidak valid (gunakan awalan 08 atau 628, 10–14 digit).',
    ];

    public function showLogin()
    {
        return view('pengemudi.login');
    }

    public function showRegister()
    {
        return view('pengemudi.register');
    }

    public function register(Request $request)
    {
        $this->samakanNamaInput($request);

        $aturanPassword = ['required', 'string', 'min:6'];
        if ($request->filled('password_confirmation')) {
            $aturanPassword[] = 'confirmed';
        }

        $data = $request->validate(array_merge([
            'nama_pengemudi' => 'required|string|max:100',
            'identifier'     => 'required|email|max:50|unique:user,identifier',
            'no_hp'          => array_merge(['nullable'], self::ATURAN_NO_HP),
            'no_sim'         => 'nullable|string|max:30',
            'password'       => $aturanPassword,
        ]), array_merge([
            'identifier.unique'       => 'Email sudah terdaftar.',
            'identifier.email'        => 'Format email tidak valid.',
            'identifier.max'          => 'Email maksimal 50 karakter.',
            'password.min'            => 'Password minimal 6 karakter.',
            'password.confirmed'      => 'Konfirmasi password tidak cocok.',
            'nama_pengemudi.required' => 'Nama wajib diisi.',
        ], self::PESAN_NO_HP));

        $role = Role::where('nma_role', 'pengemudi')->first();

        if (! $role) {
            return back()
                ->withErrors(['identifier' => 'Role pengemudi belum tersedia. Hubungi admin.'])
                ->withInput();
        }

        DB::transaction(function () use ($data, $role) {
            $user = new User();
            $user->forceFill([
                'id_role'      => $role->id_role,
                'identifier'   => $data['identifier'],
                'password'     => $data['password'],
                'status'       => 'aktif',
                'failed_login' => 0,
                'created_at'   => now('Asia/Jakarta'),
            ])->save();

            Pengemudi::create([
                'id_user'        => $user->id_user,
                'nama_pengemudi' => $data['nama_pengemudi'],
                'no_hp'          => $data['no_hp'] ?? null,
                'no_sim'         => $data['no_sim'] ?? null,
            ]);
        });

        return redirect()
            ->route('login')
            ->with('success', 'Registrasi berhasil. Silakan login.');
    }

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

        $data = $request->validate(array_merge([
            'nama_pengemudi' => 'required|string|max:100',
            'identifier'     => [
                'sometimes', 'required', 'email', 'max:50',
                Rule::unique('user', 'identifier')->ignore($user->id_user, 'id_user'),
            ],
            'no_hp'    => array_merge(['required'], self::ATURAN_NO_HP),
            'no_sim'   => 'nullable|string|max:30',
            'password' => 'nullable|string|min:6',
        ]), array_merge([
            'identifier.unique' => 'Email sudah dipakai akun lain.',
            'password.min'      => 'Password minimal 6 karakter.',
        ], self::PESAN_NO_HP));

        DB::transaction(function () use ($user, $pengemudi, $data) {
            if (isset($data['identifier'])) {
                $user->identifier = $data['identifier'];
            }

            if (! empty($data['password'])) {
                $user->password = $data['password'];
            }

            $user->save();

            $pengemudi->update([
                'nama_pengemudi' => $data['nama_pengemudi'],
                'no_hp'          => $data['no_hp'],
                'no_sim'         => array_key_exists('no_sim', $data) ? $data['no_sim'] : $pengemudi->no_sim,
            ]);
        });

        return redirect()
            ->route('pengemudi.profile')
            ->with('success', 'Profil berhasil diperbarui.');
    }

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

        return redirect()->route('login');
    }

    private function pengemudiLogin(): Pengemudi
    {
        $pengemudi = Auth::user()?->pengemudi;

        abort_unless($pengemudi, 403, 'Data pengemudi tidak ditemukan untuk akun ini.');

        return $pengemudi;
    }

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