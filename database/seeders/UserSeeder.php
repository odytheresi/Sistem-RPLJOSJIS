<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $role = DB::table('role')->pluck('id_role', 'nma_role');
        $now  = now();

        // Rafael di database masih memakai identifier 'rafael'.
        // Ubah jadi email + password baru, id_user tetap sama (4).
        DB::table('user')
            ->where('identifier', 'rafael')
            ->update([
                'identifier' => 'rafael@gmail.com',
                'password'   => Hash::make('rafael2026'),
                'updated_at' => $now,
            ]);

        DB::table('user')->upsert([
            [
                'id_role'    => $role['admin'],
                'identifier' => 'AN001',
                'password'   => Hash::make('admin01'),
                'status'     => 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_role'    => $role['admin'],
                'identifier' => 'AN002',
                'password'   => Hash::make('admin02'),
                'status'     => 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_role'    => $role['admin'],
                'identifier' => 'AN003',
                'password'   => Hash::make('admin03'),
                'status'     => 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_role'    => $role['admin'],
                'identifier' => 'AN004',
                'password'   => Hash::make('admin04'),
                'status'     => 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_role'    => $role['operator'],
                'identifier' => 'OP001',
                'password'   => Hash::make('operator123'),
                'status'     => 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_role'    => $role['operator'],
                'identifier' => 'OP002',
                'password'   => Hash::make('hendra2026'),
                'status'     => 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_role'    => $role['operator'],
                'identifier' => 'OP003',
                'password'   => Hash::make('Mayales123'),
                'status'     => 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_role'    => $role['operator'],
                'identifier' => 'OP004',
                'password'   => Hash::make('Fajar2026'),
                'status'     => 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_role'    => $role['pengemudi'],
                'identifier' => 'rafael@gmail.com',
                'password'   => Hash::make('rafael2026'),
                'status'     => 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_role'    => $role['pengemudi'],
                'identifier' => 'hujan@gmail.com',
                'password'   => Hash::make('hujan2026'),
                'status'     => 'nonaktif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_role'    => $role['pengemudi'],
                'identifier' => 'rafius@gmail.com',
                'password'   => Hash::make('rafius2026'),
                'status'     => 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_role'    => $role['pengemudi'],
                'identifier' => 'samlaut@gmail.com',
                'password'   => Hash::make('samlaut2026'),
                'status'     => 'nonaktif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_role'    => $role['pengemudi'],
                'identifier' => 'wuli@gmail.com',
                'password'   => Hash::make('wuli2026'),
                'status'     => 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ], ['identifier'], ['id_role', 'password', 'status', 'updated_at']);
    }
}