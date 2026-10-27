<?php

namespace Database\Seeders\Media;

use App\Models\MediaCategory;
use App\Models\MediaFolder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AttachmentMediaSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedCategories();
        $this->seedFolders();
    }

    private function seedCategories(): void
    {
        $categories = [
            ['name' => 'Drawing',     'code' => 'drawing',     'description' => 'Construction drawings, plans, and revisions.'],
            ['name' => 'Invoice',     'code' => 'invoice',     'description' => 'Vendor and supplier invoices.'],
            ['name' => 'Photo',       'code' => 'photo',       'description' => 'Site photos and visual documentation.'],
            ['name' => 'Report',      'code' => 'report',      'description' => 'Progress, inspection, and general reports.'],
            ['name' => 'Certificate', 'code' => 'certificate', 'description' => 'Certificates of completion, compliance, and testing.'],
            ['name' => 'Contract',    'code' => 'contract',    'description' => 'Signed contracts, agreements, and amendments.'],
            ['name' => 'Receipt',     'code' => 'receipt',     'description' => 'Purchase and delivery receipts.'],
            ['name' => 'Other',       'code' => 'other',       'description' => 'Miscellaneous files that do not fit a specific category.'],
        ];

        foreach ($categories as $cat) {
            MediaCategory::query()->updateOrCreate(
                ['code' => $cat['code']],
                [
                    'name'        => $cat['name'],
                    'description' => $cat['description'],
                    'system'      => true,
                ]
            );
        }
    }

    private function seedFolders(): void
    {
        $topLevel = [
            ['name' => 'Project',         'slug' => 'project',         'description' => 'Files attached to project records.'],
            ['name' => 'Site',             'slug' => 'site',             'description' => 'Files attached to site records.'],
            ['name' => 'Employee',         'slug' => 'employee',         'description' => 'Files attached to employee records.'],
            ['name' => 'Equipment',        'slug' => 'equipment',        'description' => 'Files attached to equipment assets.'],
            ['name' => 'Material',         'slug' => 'material',         'description' => 'Material transfer and issuance attachments.'],
            ['name' => 'Progress Report',  'slug' => 'progress-report',  'description' => 'Files attached to site progress reports.'],
            ['name' => 'Purchase',         'slug' => 'purchase',         'description' => 'Purchase receipts and procurement documents.'],
            ['name' => 'General',          'slug' => 'general',          'description' => 'General uploads not tied to a specific module.'],
        ];

        foreach ($topLevel as $folder) {
            $parent = MediaFolder::query()->updateOrCreate(
                ['slug' => $folder['slug']],
                [
                    'name'        => $folder['name'],
                    'description' => $folder['description'],
                    'parent_id'   => null,
                    'system'      => true,
                ]
            );

            // Create sub-folders for Equipment
            if ($folder['slug'] === 'equipment') {
                foreach ([
                    ['name' => 'Maintenance', 'slug' => 'equipment-maintenance', 'description' => 'Equipment maintenance records and reports.'],
                    ['name' => 'Movement',    'slug' => 'equipment-movement',    'description' => 'Equipment movement and transfer documents.'],
                ] as $sub) {
                    MediaFolder::query()->updateOrCreate(
                        ['slug' => $sub['slug']],
                        [
                            'name'        => $sub['name'],
                            'description' => $sub['description'],
                            'parent_id'   => $parent->id,
                            'system'      => true,
                        ]
                    );
                }
            }
        }
    }
}
