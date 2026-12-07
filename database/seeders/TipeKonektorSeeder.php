<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TipeKonektorSeeder extends Seeder
{
    public function run(): void
    {
        // Nama kolom dideteksi otomatis (nama_konektor / nm_konektor),
        // sama seperti di ChargingStationSeeder.
        $col = Schema::hasColumn('tipe_konektor', 'nama_konektor') ? 'nama_konektor' : 'nm_konektor';

        $hasTimestamps = Schema::hasColumn('tipe_konektor', 'created_at')
            && Schema::hasColumn('tipe_konektor', 'updated_at');

        $now = now();

        $data = [
            // AC: dipakai di charger 7 - 22 kW
            ['nama' => 'Type 2',  'jenis_charging' => 'AC Type 2'],
            // DC: dipakai di fast charging 50 - 150 kW
            ['nama' => 'CCS2',    'jenis_charging' => 'DC Fast Charging'],
            ['nama' => 'CHAdeMO', 'jenis_charging' => 'DC Fast Charging'],
            ['nama' => 'GB/T',    'jenis_charging' => 'DC Fast Charging'],
        ];

        foreach ($data as $row) {
            $values = ['jenis_charging' => $row['jenis_charging']];

            if ($hasTimestamps) {
                $values += ['created_at' => $now, 'updated_at' => $now];
            }

            DB::table('tipe_konektor')->updateOrInsert(
                [$col => $row['nama']],
                $values
            );
        }
    }
}