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
            ['CHG-MLB-01', 'SPKLU Malioboro',   'Type 2', 22,  'tersedia'],
            ['CHG-MLB-02', 'SPKLU Malioboro',   'CCS2',   50,  'digunakan'],
            ['CHG-TGU-01', 'SPKLU Tugu Jogja',  'Type 2', 22,  'tersedia'],
            ['CHG-TGU-02', 'SPKLU Tugu Jogja',  'CCS2',   60,  'perbaikan'],
            ['CHG-UGM-01', 'SPKLU UGM',         'Type 2', 11,  'tersedia'],
            ['CHG-UGM-02', 'SPKLU UGM',         'CHAdeMO',50,  'error'],
            ['CHG-YIA-01', 'SPKLU Bandara YIA', 'CCS2',   120, 'tersedia'],
            ['CHG-YIA-02', 'SPKLU Bandara YIA', 'Type 2', 22,  'tersedia'],
            ['CHG-PRB-01', 'SPKLU Prambanan',   'CCS2',   50,  'tersedia'],
        ];

        foreach ($data as [$kode, $stasiun, $konektor, $daya, $status]) {
            $idStation  = DB::table('charging_station')->where('nama_st', $stasiun)->value('id_station');
            $idKonektor = DB::table('tipe_konektor')->where('nm_konektor', $konektor)->value('id_konektor');

            if (!$idStation || !$idKonektor) {
                $this->command->warn("Lewati {$kode}: stasiun atau konektor belum ada.");
                continue;
            }

            DB::table('charger')->updateOrInsert(
                ['kd_charger' => $kode],
                [
                    'id_station'  => $idStation,
                    'id_konektor' => $idKonektor,
                    'daya_maks'   => $daya,
                    'status'      => $status,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]
            );
        }
    }
}