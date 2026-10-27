<?php

namespace Database\Seeders\Documents;

use App\Enums\RecordStatus;
use App\Repositories\DocumentCategoryRepository;
use Illuminate\Database\Seeder;

class DocumentCategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['name' => 'Drawings', 'code' => 'drawings', 'description' => 'Construction drawings, revisions, and related markups.'],
            ['name' => 'Contracts', 'code' => 'contracts', 'description' => 'Contracts, agreements, and signed commercial records.'],
            ['name' => 'Site Reports', 'code' => 'site-reports', 'description' => 'Daily, weekly, monthly, and ad hoc site reports.'],
            ['name' => 'Progress Photos', 'code' => 'progress-photos', 'description' => 'Visual progress evidence and dated site photography.'],
            ['name' => 'Technical Documents', 'code' => 'technical-documents', 'description' => 'Specifications, calculations, and technical submissions.'],
            ['name' => 'Safety Documents', 'code' => 'safety-documents', 'description' => 'Safety plans, checklists, incidents, and compliance records.'],
        ] as $category) {
            DocumentCategoryRepository::query()->updateOrCreate(
                ['code' => $category['code']],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'status' => RecordStatus::Active->value,
                ]
            );
        }

        $this->call(DocumentRepositorySeeder::class);
    }
}
