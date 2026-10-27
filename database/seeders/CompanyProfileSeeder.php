<?php

namespace Database\Seeders;

use Database\Seeders\Company\CompanyProfileSeeder as ModuleCompanyProfileSeeder;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ModuleCompanyProfileSeeder::class);
    }
}
