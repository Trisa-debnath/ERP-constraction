<?php

namespace Database\Seeders;

use Database\Seeders\Company\GeneralSettingSeeder as ModuleGeneralSettingSeeder;
use Illuminate\Database\Seeder;

class GeneralSettingSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ModuleGeneralSettingSeeder::class);
    }
}
