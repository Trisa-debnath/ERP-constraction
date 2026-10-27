<?php

namespace Database\Seeders\Equipment;

use App\Enums\RecordStatus;
use App\Models\EquipmentCategory;
use Illuminate\Database\Seeder;

class EquipmentCategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->categories() as $category) {
            EquipmentCategory::query()->updateOrCreate(
                ['code' => $category['code']],
                $category
            );
        }
    }

    private function categories(): array
    {
        return [
            ['name' => 'Heavy Machinery', 'code' => 'EQ-HEAVY', 'description' => 'Excavators, loaders, rollers, cranes, and core heavy plant.', 'status' => RecordStatus::Active->value],
            ['name' => 'Vehicles', 'code' => 'EQ-VEH', 'description' => 'Company and project vehicles used for transport and field supervision.', 'status' => RecordStatus::Active->value],
            ['name' => 'Tools', 'code' => 'EQ-TOOLS', 'description' => 'Portable construction tools, workshop tools, and hand tools.', 'status' => RecordStatus::Active->value],
            ['name' => 'Electrical Equipment', 'code' => 'EQ-ELEC', 'description' => 'Generators, welding sets, power distribution, and electrical support equipment.', 'status' => RecordStatus::Active->value],
            ['name' => 'Safety Equipment', 'code' => 'EQ-SAFE', 'description' => 'Site safety assets, emergency response gear, and monitoring devices.', 'status' => RecordStatus::Active->value],
            ['name' => 'Site Assets', 'code' => 'EQ-ASSET', 'description' => 'Cabins, furniture, pumps, barriers, and reusable project support assets.', 'status' => RecordStatus::Active->value],
            ['name' => 'Other Equipment', 'code' => 'EQ-OTHER', 'description' => 'Equipment items that do not fit other standard construction categories.', 'status' => RecordStatus::Active->value],
        ];
    }
}
