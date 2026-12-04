<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MateriModelTest extends TestCase
{
    use DatabaseTransactions;

    private function createUser(string $nama, int $idRole, string $password = 'password123'): int
    {
        return DB::table('login')->insertGetId([
            'id_role'  => $idRole,
            'nma_user' => $nama,
            'no_hp'    => '081234567890',
            'email'    => $nama . '@example.com',
            'pass'     => Hash::make($password),
            'status'   => 'aktif',
        ]);
    }

    private function kirimLogin(array $data)
    {
        return $this->withSession(['_token' => 'token-uji'])
            ->post('/login', $data + ['_token' => 'token-uji']);
    }

    public function test_example(): void
    {
        $this->get('/')->assertStatus(302);
    }

    public function test_login_gagal_jika_validasi_tidak_memenuhi(): void
    {
        $response = $this->kirimLogin(['login' => '', 'pass' => '']);

        $response->assertRedirect();
        $response->assertSessionHasErrors(['login', 'pass']);
        $this->assertNull(session('user_id'));
    }

    public function test_login_gagal_jika_email_tidak_ditemukan(): void
    {
        $response = $this->kirimLogin([
            'login' => 'tidakada-' . uniqid() . '@example.com',
            'pass'  => 'password123',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('login');
        $this->assertNull(session('user_id'));
    }

    public function test_login_gagal_jika_password_salah(): void
    {
        $nama = 'user-' . uniqid();
        $this->createUser($nama, 2);

        $response = $this->kirimLogin(['login' => $nama, 'pass' => 'salahbanget']);

        $response->assertRedirect();
        $response->assertSessionHasErrors('login');
        $this->assertNull(session('user_id'));
    }

    public function test_login_berhasil_sebagai_operator(): void
    {
        $nama = 'operator-' . uniqid();
        $id = $this->createUser($nama, 2);

        $response = $this->kirimLogin(['login' => $nama, 'pass' => 'password123']);

        $response->assertRedirect('/operator/dashboard');
        $this->assertEquals($id, session('user_id'));
    }

    public function test_login_berhasil_sebagai_pengemudi(): void
    {
        $nama = 'pengemudi-' . uniqid();
        $id = $this->createUser($nama, 3);

        $response = $this->kirimLogin(['login' => $nama . '@example.com', 'pass' => 'password123']);

        $response->assertRedirect('/pengemudi/dashboard');
        $this->assertEquals($id, session('user_id'));
    }

    public function test_login_berhasil_sebagai_admin(): void
    {
        $nama = 'admin-' . uniqid();
        $id = $this->createUser($nama, 1);

        $response = $this->kirimLogin(['login' => $nama, 'pass' => 'password123']);

        $response->assertRedirect('/admin/dashboard');
        $this->assertEquals($id, session('user_id'));
    }
}