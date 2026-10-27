<?php

namespace Database\Seeders;

use Database\Seeders\Access\RolesAndPermissionsSeeder as AccessRolesAndPermissionsSeeder;
use Illuminate\Database\Seeder;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AccessRolesAndPermissionsSeeder::class);
    }
}
