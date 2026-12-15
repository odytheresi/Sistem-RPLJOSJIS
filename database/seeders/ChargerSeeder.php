<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChargerSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // [kd_charger, nama stasiun, nama konektor, daya (kW), status]
        $data = [
            // [kd_charger, nama stasiun, nama konektor, daya (kW), status]
            ['MLB-01', 'SPKLU Malioboro Plaza', 'CCS2', 120, 'tersedia'],
            ['MLB-02', 'SPKLU Malioboro Plaza', 'CCS2', 120, 'digunakan'],
            ['MLB-03', 'SPKLU Malioboro Plaza', 'Type 2', 22, 'tersedia'],

            ['TGU-01', 'SPKLU Tugu Station', 'CHAdeMO', 50, 'tersedia'],
            ['TGU-02', 'SPKLU Tugu Station', 'Type 2', 22, 'error'],

            ['JCM-01', 'SPKLU Jogja City Mall', 'CCS2', 150, 'tersedia'],
            ['JCM-02', 'SPKLU Jogja City Mall', 'CCS2', 150, 'tersedia'],
            ['JCM-03', 'SPKLU Jogja City Mall', 'GB/T DC', 60, 'digunakan'],
            ['JCM-04', 'SPKLU Jogja City Mall', 'Type 2', 22, 'tersedia'],

            ['UGM-01', 'SPKLU Kampus UGM', 'CCS2', 60, 'perbaikan'],
            ['UGM-02', 'SPKLU Kampus UGM', 'Type 2', 22, 'error'],

        ];

        foreach ($data as [$kode, $stasiun, $konektor, $daya, $status]) {
            $idStation = DB::table('charging_station')->where('nama_st', $stasiun)->value('id_station');
            $idKonektor = DB::table('tipe_konektor')->where('nama_konektor', $konektor)->value('id_konektor');

            if (! $idStation || ! $idKonektor) {
                $this->command->warn("Lewati {$kode}: stasiun atau konektor belum ada.");

                continue;
            }

            DB::table('charger')->updateOrInsert(
                ['kd_charger' => $kode],
                [
                    'id_station' => $idStation,
                    'id_konektor' => $idKonektor,
                    'daya_maks' => $daya,
                    'status' => $status,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
