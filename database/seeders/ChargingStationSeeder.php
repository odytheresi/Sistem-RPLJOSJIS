<?php

namespace Database\Seeders;

use App\Models\Operator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChargingStationSeeder extends Seeder
{
    public function run(): void
    {
        $idOperator = Operator::query()->value('id_operator');

        if (!$idOperator) {
            $this->command->error('Belum ada data operator. Buat operator (akun login) dulu sebelum menjalankan seeder ini.');
            return;
        }

        $now = now();

        $data = [
            ['nama_st' => 'SPKLU Malioboro',      'alamat' => 'Jl. Malioboro No. 52, Sosromenduran, Gedong Tengen, Yogyakarta', 'longitude' => 110.36570000, 'latitude' => -7.79330000, 'status' => 'aktif'],
            ['nama_st' => 'SPKLU Tugu Jogja',     'alamat' => 'Jl. Margo Utomo, Gowongan, Jetis, Yogyakarta',                   'longitude' => 110.36700000, 'latitude' => -7.78290000, 'status' => 'aktif'],
            ['nama_st' => 'SPKLU UGM',            'alamat' => 'Jl. Kaliurang, Bulaksumur, Caturtunggal, Sleman',                'longitude' => 110.37750000, 'latitude' => -7.76890000, 'status' => 'aktif'],
            ['nama_st' => 'SPKLU Bandara YIA',    'alamat' => 'Jl. Wates-Purworejo KM 45, Glagah, Temon, Kulon Progo',          'longitude' => 110.05420000, 'latitude' => -7.90030000, 'status' => 'aktif'],
            ['nama_st' => 'SPKLU Prambanan',      'alamat' => 'Jl. Raya Solo-Yogyakarta KM 16, Prambanan, Klaten',              'longitude' => 110.49140000, 'latitude' => -7.75200000, 'status' => 'nonaktif'],
        ];

        foreach ($data as $row) {
            DB::table('charging_station')->updateOrInsert(
                ['nama_st' => $row['nama_st']],
                $row + ['id_operator' => $idOperator, 'created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}