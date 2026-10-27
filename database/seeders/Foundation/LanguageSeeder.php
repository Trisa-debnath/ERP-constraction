<?php

namespace Database\Seeders\Foundation;

use App\Models\Language;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['title' => 'English', 'name' => 'en', 'direction' => 'ltr'],
            ['title' => 'French', 'name' => 'fr', 'direction' => 'ltr'],
        ] as $language) {
            Language::query()->firstOrCreate(
                ['name' => $language['name']],
                $language
            );
        }

        $this->command?->info('✅ Foundation languages seeded');
    }
}
