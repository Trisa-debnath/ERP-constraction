<?php

namespace Database\Seeders;

use Database\Seeders\HR\HrMasterDataSeeder as ModuleHrMasterDataSeeder;
use Illuminate\Database\Seeder;

class HrMasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ModuleHrMasterDataSeeder::class);
    }
}
