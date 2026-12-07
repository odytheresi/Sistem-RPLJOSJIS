<?php

namespace Database\Seeders;

use App\Models\Pengemudi;
use App\Models\User;
use Illuminate\Database\Seeder;

class PengemudiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['identifier' => 'hujan@gmail.com',   'nama_pengemudi' => 'Alam Hujan',     'no_hp' => '082112345674', 'no_sim' => '12345678911'],
            ['identifier' => 'rafius@gmail.com',  'nama_pengemudi' => 'Rafael Xaverius', 'no_hp' => '081244537821', 'no_sim' => '333222114'],
            ['identifier' => 'samlaut@gmail.com', 'nama_pengemudi' => 'Samudra Laut',    'no_hp' => '081134562210', 'no_sim' => '98673421'],
            ['identifier' => 'wuli@gmail.com',    'nama_pengemudi' => 'Wartana Uli',     'no_hp' => '083340122123', 'no_sim' => '56474321'],
            ['identifier' => 'rafael@gmail.com',  'nama_pengemudi' => 'Rafael',          'no_hp' => '081234567890', 'no_sim' => '123456789012'],
        ];

        foreach ($data as $row) {
            $user = User::where('identifier', $row['identifier'])->first();

            if (! $user) {
                $this->command->warn("User {$row['identifier']} tidak ditemukan, jalankan UserSeeder dulu.");
                continue;
            }

            Pengemudi::updateOrCreate(
                ['id_user' => $user->getKey()],
                [
                    'nama_pengemudi' => $row['nama_pengemudi'],
                    'no_hp'          => $row['no_hp'],
                    'no_sim'         => $row['no_sim'],
                ]
            );
        }
    }
}