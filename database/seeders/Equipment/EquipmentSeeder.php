<?php

namespace Database\Seeders\Equipment;

use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            EquipmentCategorySeeder::class,
            EquipmentFleetSeeder::class,
            EquipmentMaintenanceSeeder::class,
        ]);
    }
}
