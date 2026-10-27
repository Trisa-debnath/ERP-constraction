<?php

namespace Database\Seeders;

use Database\Seeders\Demo\ConstructionDemoSeeder as ModuleConstructionDemoSeeder;
use Illuminate\Database\Seeder;

class ConstructionDemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ModuleConstructionDemoSeeder::class);
    }
}
