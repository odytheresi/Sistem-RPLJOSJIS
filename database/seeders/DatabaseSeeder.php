<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            TipeKonektorSeeder::class,
            ChargingStationSeeder::class,
            ChargerSeeder::class,
            TarifSeeder::class,
        ]);
    }
}