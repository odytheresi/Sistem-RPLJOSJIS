<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class SesiAktifTest extends TestCase
{
    private function pengguna(): User
    {
        $user = new User;
        $user->id_user = 99;
        $user->identifier = 'operator@example.com';
        $user->status = 'aktif';
        $user->setRelation('role', new Role([
            'nma_role' => 'operator',
            'status' => 'aktif',
        ]));

        return $user;
    }

    private function daftarkanRouteUji(): void
    {
        Route::middleware(['web', 'auth', 'sesi.aktif'])
            ->get('/__sesi-aktif', fn () => 'ok');
    }

    public function test_sesi_web_yang_tidak_aktif_dialihkan_ke_login(): void
    {
        $this->daftarkanRouteUji();

        $user = $this->pengguna();
        $key = 'sesi_terakhir_web_'.$user->getAuthIdentifier();

        $this->actingAs($user)
            ->withSession([$key => now()->subMinutes(16)->timestamp])
            ->get('/__sesi-aktif')
            ->assertRedirect(route('login', ['sesi' => 'berakhir']));

        $this->get(route('login', ['sesi' => 'berakhir']))
            ->assertSee('Sesi berakhir karena tidak aktif. Silakan login kembali.');

        $this->assertGuest();
    }

    public function test_sesi_web_yang_masih_aktif_diperbarui(): void
    {
        $this->daftarkanRouteUji();

        $user = $this->pengguna();
        $key = 'sesi_terakhir_web_'.$user->getAuthIdentifier();

        $this->actingAs($user)
            ->withSession([$key => now()->subMinutes(14)->timestamp])
            ->get('/__sesi-aktif')
            ->assertOk();

        $this->assertGreaterThan(now()->subMinute()->timestamp, session($key));
    }

    public function test_sesi_web_baru_mencatat_waktu_aktivitas(): void
    {
        $this->daftarkanRouteUji();

        $user = $this->pengguna();
        $key = 'sesi_terakhir_web_'.$user->getAuthIdentifier();

        $this->actingAs($user)
            ->get('/__sesi-aktif')
            ->assertOk();

        $this->assertNotNull(session($key));
    }
}
