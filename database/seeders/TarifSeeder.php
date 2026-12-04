<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TarifSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // [kd_charger, harga per kWh, berlaku mulai]
        $data = [
            ['CHG-MLB-01', 2200, '2025-01-01'],
            ['CHG-MLB-01', 2400, '2026-01-01'],
            ['CHG-MLB-02', 2800, '2025-06-01'],
            ['CHG-TGU-01', 2200, '2025-01-01'],
            ['CHG-TGU-02', 3000, '2025-01-01'],
            ['CHG-TGU-02', 3200, '2026-03-01'],
            ['CHG-UGM-01', 2000, '2025-01-01'],
            ['CHG-UGM-02', 2800, '2025-01-01'],
            ['CHG-YIA-01', 3500, '2025-01-01'],
            ['CHG-YIA-02', 2300, '2025-01-01'],
            // CHG-PRB-01 sengaja tanpa tarif
        ];

        foreach ($data as [$kode, $harga, $mulai]) {
            $idCharger = DB::table('charger')->where('kd_charger', $kode)->value('id_charger');

            if (!$idCharger) {
                $this->command->warn("Lewati tarif {$kode}: charger belum ada.");
                continue;
            }

            DB::table('tarifs')->updateOrInsert(
                ['id_charger' => $idCharger, 'berlaku_mulai' => $mulai],
                ['harga_per_kWh' => $harga, 'created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}