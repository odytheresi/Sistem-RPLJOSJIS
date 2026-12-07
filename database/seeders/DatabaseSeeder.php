<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            AdminSeeder::class,
            OperatorSeeder::class,
            TipeKonektorSeeder::class,
            ChargingStationSeeder::class,
            HakAksesSeeder::class,
            PengemudiSeeder::class,
            DataStasiunSeeder::class,
            ChargerSeeder::class,
            TarifSeeder::class,
        ]);
    }
}
