<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipeKonektorSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $data = [
            ['nm_konektor' => 'Type 2',        'jenis_charging' => 'AC'],
            ['nm_konektor' => 'CCS2',          'jenis_charging' => 'DC Fast Charging'],
            ['nm_konektor' => 'CHAdeMO',       'jenis_charging' => 'DC Fast Charging'],
            ['nm_konektor' => 'GB/T',          'jenis_charging' => 'DC Fast Charging'],
        ];

        foreach ($data as $row) {
            DB::table('tipe_konektor')->updateOrInsert(
                ['nm_konektor' => $row['nm_konektor']],
                $row + ['created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}