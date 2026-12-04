<?php

namespace Database\Seeders;

use App\Models\Charger;
use App\Models\ChargingStation;
use App\Models\Operator;
use App\Models\Tarif;
use App\Models\TipeKonektor;
use Illuminate\Database\Seeder;

class DataStasiunSeeder extends Seeder
{
    public function run(): void
    {
        // Stasiun dimiliki operator pertama yang ada di tabel operator
        $operator = Operator::first();

        if (! $operator) {
            $this->command->error('Tabel operator masih kosong. Tambahkan minimal satu operator dulu.');
            return;
        }

        /* ---------- 1. Tipe konektor ---------- */
        $konektorData = [
            ['nm_konektor' => 'Type 2',   'jenis_charging' => 'AC'],
            ['nm_konektor' => 'CCS2',     'jenis_charging' => 'DC'],
            ['nm_konektor' => 'CHAdeMO',  'jenis_charging' => 'DC'],
            ['nm_konektor' => 'GB/T DC',  'jenis_charging' => 'DC'],
        ];

        $konektor = [];
        foreach ($konektorData as $k) {
            $konektor[$k['nm_konektor']] = TipeKonektor::firstOrCreate(
                ['nm_konektor' => $k['nm_konektor']],
                $k
            );
        }

        /* ---------- 2. Stasiun + charger + tarif ---------- */
        // Charger: [kode, konektor, daya_maks (kW), status, tarif per kWh]
        $stasiun = [
            [
                'nama_st'   => 'SPKLU Malioboro Plaza',
                'alamat'    => 'Jl. Malioboro No. 52, Sosromenduran, Gedong Tengen, Yogyakarta',
                'latitude'  => -7.792800,
                'longitude' => 110.365900,
                'status'    => 'aktif',
                'chargers'  => [
                    ['MLB-01', 'CCS2',    120, 'tersedia',  3200],
                    ['MLB-02', 'CCS2',    120, 'digunakan', 3200],
                    ['MLB-03', 'Type 2',   22, 'tersedia',  2500],
                ],
            ],
            [
                'nama_st'   => 'SPKLU Tugu Station',
                'alamat'    => 'Jl. Pangeran Mangkubumi No. 1, Gowongan, Jetis, Yogyakarta',
                'latitude'  => -7.789200,
                'longitude' => 110.363400,
                'status'    => 'aktif',
                'chargers'  => [
                    ['TGU-01', 'CHAdeMO',  50, 'tersedia',  3000],
                    ['TGU-02', 'Type 2',   22, 'error',     2500],
                ],
            ],
            [
                'nama_st'   => 'SPKLU Jogja City Mall',
                'alamat'    => 'Jl. Magelang KM 6, Sleman, Daerah Istimewa Yogyakarta',
                'latitude'  => -7.752100,
                'longitude' => 110.360700,
                'status'    => 'aktif',
                'chargers'  => [
                    ['JCM-01', 'CCS2',    150, 'tersedia',  3400],
                    ['JCM-02', 'CCS2',    150, 'tersedia',  3400],
                    ['JCM-03', 'GB/T DC',  60, 'digunakan', 3000],
                    ['JCM-04', 'Type 2',   22, 'tersedia',  2500],
                ],
            ],
            [
                // Semua charger tidak tersedia -> untuk menguji modal "tidak bisa digunakan"
                'nama_st'   => 'SPKLU Kampus UGM',
                'alamat'    => 'Jl. Kaliurang, Bulaksumur, Depok, Sleman, Yogyakarta',
                'latitude'  => -7.770700,
                'longitude' => 110.377500,
                'status'    => 'maintenance',
                'chargers'  => [
                    ['UGM-01', 'CCS2',    60, 'perbaikan', 3000],
                    ['UGM-02', 'Type 2',  22, 'error',     2500],
                ],
            ],
            [
                // Belum punya charger -> untuk menguji tampilan stasiun kosong
                'nama_st'   => 'SPKLU Bandara YIA',
                'alamat'    => 'Jl. Wates KM 45, Temon, Kulon Progo, Daerah Istimewa Yogyakarta',
                'latitude'  => -7.900500,
                'longitude' => 110.057300,
                'status'    => 'nonaktif',
                'chargers'  => [],
            ],
        ];

        foreach ($stasiun as $s) {
            $station = ChargingStation::firstOrCreate(
                ['nama_st' => $s['nama_st']],
                [
                    'id_operator' => $operator->id_operator,
                    'alamat'      => $s['alamat'],
                    'latitude'    => $s['latitude'],
                    'longitude'   => $s['longitude'],
                    'status'      => $s['status'],
                ]
            );

            foreach ($s['chargers'] as [$kode, $namaKonektor, $daya, $status, $harga]) {
                $charger = Charger::firstOrCreate(
                    ['kd_charger' => $kode],
                    [
                        'id_station'  => $station->id_station,
                        'id_konektor' => $konektor[$namaKonektor]->id_konektor,
                        'daya_maks'   => $daya,
                        'status'      => $status,
                    ]
                );

                // Tarif lama (riwayat) + tarif terbaru
                Tarif::firstOrCreate(
                    ['id_charger' => $charger->id_charger, 'berlaku_mulai' => '2026-01-01'],
                    ['harga_per_kWh' => $harga - 200]
                );
                Tarif::firstOrCreate(
                    ['id_charger' => $charger->id_charger, 'berlaku_mulai' => '2026-07-01'],
                    ['harga_per_kWh' => $harga]
                );
            }
        }

        $this->command->info('Seeder stasiun, konektor, charger, dan tarif selesai.');
    }
}
