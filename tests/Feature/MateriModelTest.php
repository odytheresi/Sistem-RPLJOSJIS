<?php

namespace Tests\Feature;

use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class MateriModelTest extends TestCase
{
    // 1. Halaman login dapat dibuka
    public function test_halaman_login_pengemudi_dapat_dibuka(): void
    {
        $response = $this->get(route('pengemudi.login'));

        $response->assertOk();
    }

    // 2. Login gagal jika input kosong
    public function test_login_gagal_jika_input_kosong(): void
    {
        $response = $this->post(route('pengemudi.login.process'), [
            'nma_user' => '',
            'password' => '',
        ]);

        $response->assertSessionHasErrors(['nma_user', 'password']);
    }

    // 3. Login gagal jika nama tidak ditemukan
    public function test_login_gagal_jika_nama_pengemudi_tidak_ditemukan(): void
    {
        $guard = $this->mockGuard();

        $guard->shouldReceive('attempt')
            ->once()
            ->with([
                'nma_user' => 'pengemudi_tidak_ada',
                'password' => 'password123',
                'status' => 'aktif',
            ])
            ->andReturn(false);

        $response = $this->post(route('pengemudi.login.process'), [
            'nma_user' => 'pengemudi_tidak_ada',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('nma_user');
    }

    // 4. Login gagal jika password salah
    public function test_login_gagal_jika_password_salah(): void
    {
        $guard = $this->mockGuard();

        $guard->shouldReceive('attempt')
            ->once()
            ->with([
                'nma_user' => 'pengemudi1',
                'password' => 'password_salah',
                'status' => 'aktif',
            ])
            ->andReturn(false);

        $response = $this->post(route('pengemudi.login.process'), [
            'nma_user' => 'pengemudi1',
            'password' => 'password_salah',
        ]);

        $response->assertSessionHasErrors('nma_user');
    }

    // 5. Login menggunakan status akun aktif
    public function test_login_hanya_menggunakan_akun_aktif(): void
    {
        $guard = $this->mockGuard();

        $guard->shouldReceive('attempt')
            ->once()
            ->with([
                'nma_user' => 'pengemudi_nonaktif',
                'password' => 'password123',
                'status' => 'aktif',
            ])
            ->andReturn(false);

        $response = $this->post(route('pengemudi.login.process'), [
            'nma_user' => 'pengemudi_nonaktif',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('nma_user');
    }

    // 6. Login berhasil
    public function test_login_pengemudi_berhasil(): void
    {
        $guard = $this->mockGuard();

        $guard->shouldReceive('attempt')
            ->once()
            ->with([
                'nma_user' => 'pengemudi1',
                'password' => 'password123',
                'status' => 'aktif',
            ])
            ->andReturn(true);

        $response = $this->post(route('pengemudi.login.process'), [
            'nma_user' => 'pengemudi1',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('pengemudi.dashboard'));
    }

    // 7. Login gagal jika nama pengemudi tidak diisi
    public function test_login_gagal_jika_nama_pengemudi_kosong(): void
    {
        $response = $this->post(route('pengemudi.login.process'), [
            'nma_user' => '',
            'password' => 'password123',
        ]);
        $response->assertSessionHasErrors('nma_user');
    }

    private function mockGuard(): StatefulGuard
    {
        $guard = \Mockery::mock(StatefulGuard::class);

        Auth::shouldReceive('guard')
            ->with('pengemudi')
            ->andReturn($guard);

        return $guard;
    }
}