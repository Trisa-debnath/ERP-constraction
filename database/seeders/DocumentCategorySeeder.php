<?php

namespace Database\Seeders;

use Database\Seeders\Documents\DocumentCategorySeeder as ModuleDocumentCategorySeeder;
use Illuminate\Database\Seeder;

class DocumentCategorySeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ModuleDocumentCategorySeeder::class);
    }
}
