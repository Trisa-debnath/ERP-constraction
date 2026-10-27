<?php

namespace Database\Seeders\Documents;

use App\Enums\AttachmentVisibility;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\DocumentFolder;
use App\Models\DocumentVersion;
use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DocumentRepositorySeeder extends Seeder
{
    public function run(): void
    {
        $site = Site::query()->where('site_code', 'SITE-MT-A')->first() ?? Site::query()->first();
        $admin = User::query()->where('email', 'admin@capitalicon.test')->first() ?? User::query()->first();
        $siteManager = User::query()->where('email', 'mahmudul.islam@capitalicon.test')->first() ?? $admin;

        if (! $site || ! $admin) {
            $this->command?->warn('DocumentRepositorySeeder skipped — site or admin not found.');

            return;
        }

        if (DocumentFolder::query()->exists()) {
            return;
        }

        $categories = DocumentCategory::query()->get()->keyBy('code');

        // -------------------------------------------------------------
        // 1. Folders
        // -------------------------------------------------------------
        $folders = [
            'drawings' => DocumentFolder::query()->create([
                'site_id' => $site->id,
                'name' => 'Architectural Drawings',
                'path' => 'Architectural Drawings',
                'created_by' => $admin->id,
            ]),
            'structural' => DocumentFolder::query()->create([
                'site_id' => $site->id,
                'name' => 'Structural Engineering & BBS',
                'path' => 'Structural Engineering & BBS',
                'created_by' => $admin->id,
            ]),
            'mep' => DocumentFolder::query()->create([
                'site_id' => $site->id,
                'name' => 'MEP Coordination',
                'path' => 'MEP Coordination',
                'created_by' => $admin->id,
            ]),
            'safety' => DocumentFolder::query()->create([
                'site_id' => $site->id,
                'name' => 'Safety & QA-QC Documents',
                'path' => 'Safety & QA-QC Documents',
                'created_by' => $admin->id,
            ]),
            'contracts' => DocumentFolder::query()->create([
                'site_id' => $site->id,
                'name' => 'Contracts & Approvals',
                'path' => 'Contracts & Approvals',
                'created_by' => $admin->id,
            ]),
        ];

        // -------------------------------------------------------------
        // 2. Controlled Documents & Versions
        // -------------------------------------------------------------
        $documentsData = [
            [
                'folder_key' => 'drawings',
                'category_code' => 'drawings',
                'document_number' => 'DOC-MTA-ARC-0101',
                'title' => 'Metro Tower Architectural General Arrangement Plan (Rev 3)',
                'description' => 'Approved for construction (AFC) architectural floor plans, elevations and section coordinates.',
                'visibility' => AttachmentVisibility::SiteUsers,
                'is_locked' => true,
                'versions' => [
                    [
                        'version_no' => 1,
                        'original_name' => 'Metro_Tower_GA_Plan_Rev1.pdf',
                        'stored_name' => 'docs/'.Str::uuid().'.pdf',
                        'storage_disk' => 'public',
                        'storage_path' => 'documents/metro_tower/drawings/Metro_Tower_GA_Plan_Rev1.pdf',
                        'mime_type' => 'application/pdf',
                        'file_extension' => 'pdf',
                        'file_size' => 4520100,
                        'checksum_sha256' => hash('sha256', 'Metro_Tower_GA_Plan_Rev1'),
                        'change_notes' => 'Initial architectural AFC release by lead architect.',
                        'uploaded_by' => $siteManager->id,
                        'uploaded_at' => now()->subMonths(3),
                    ],
                    [
                        'version_no' => 2,
                        'original_name' => 'Metro_Tower_GA_Plan_Rev3_Final.pdf',
                        'stored_name' => 'docs/'.Str::uuid().'.pdf',
                        'storage_disk' => 'public',
                        'storage_path' => 'documents/metro_tower/drawings/Metro_Tower_GA_Plan_Rev3_Final.pdf',
                        'mime_type' => 'application/pdf',
                        'file_extension' => 'pdf',
                        'file_size' => 5214000,
                        'checksum_sha256' => hash('sha256', 'Metro_Tower_GA_Plan_Rev3_Final'),
                        'change_notes' => 'Revised basement ramp turning radius and elevator lobby dimensions.',
                        'uploaded_by' => $siteManager->id,
                        'uploaded_at' => now()->subMonth(),
                    ],
                ],
            ],
            [
                'folder_key' => 'structural',
                'category_code' => 'technical-documents',
                'document_number' => 'DOC-MTA-STR-0205',
                'title' => 'Basement B1 & Podium Column Reinforcement Schedule (BBS-02)',
                'description' => 'Bar bending schedule and reinforcement detailing for columns C1 to C18 with lap splices.',
                'visibility' => AttachmentVisibility::SiteUsers,
                'is_locked' => false,
                'versions' => [
                    [
                        'version_no' => 1,
                        'original_name' => 'B1_Podium_Column_BBS_Rev2.pdf',
                        'stored_name' => 'docs/'.Str::uuid().'.pdf',
                        'storage_disk' => 'public',
                        'storage_path' => 'documents/metro_tower/structural/B1_Podium_Column_BBS_Rev2.pdf',
                        'mime_type' => 'application/pdf',
                        'file_extension' => 'pdf',
                        'file_size' => 3120000,
                        'checksum_sha256' => hash('sha256', 'B1_Podium_Column_BBS_Rev2'),
                        'change_notes' => 'Structural engineering sign-off with 500W TMT rebar detailing.',
                        'uploaded_by' => $siteManager->id,
                        'uploaded_at' => now()->subDays(20),
                    ],
                ],
            ],
            [
                'folder_key' => 'mep',
                'category_code' => 'technical-documents',
                'document_number' => 'DOC-MTA-MEP-0301',
                'title' => 'Substation Single Line Diagram & Cable Riser Schedule',
                'description' => 'Electrical SLD for 11kV HT switchgear, transformer connection and main LT distribution board.',
                'visibility' => AttachmentVisibility::SiteUsers,
                'is_locked' => false,
                'versions' => [
                    [
                        'version_no' => 1,
                        'original_name' => 'Substation_SLD_Riser_Rev1.pdf',
                        'stored_name' => 'docs/'.Str::uuid().'.pdf',
                        'storage_disk' => 'public',
                        'storage_path' => 'documents/metro_tower/mep/Substation_SLD_Riser_Rev1.pdf',
                        'mime_type' => 'application/pdf',
                        'file_extension' => 'pdf',
                        'file_size' => 2850000,
                        'checksum_sha256' => hash('sha256', 'Substation_SLD_Riser_Rev1'),
                        'change_notes' => 'DESCO approved substation design package.',
                        'uploaded_by' => $siteManager->id,
                        'uploaded_at' => now()->subDays(15),
                    ],
                ],
            ],
            [
                'folder_key' => 'safety',
                'category_code' => 'safety-documents',
                'document_number' => 'DOC-MTA-HSE-0401',
                'title' => 'Site Health, Safety & Environment (HSE) Operating Plan 2026',
                'description' => 'Comprehensive site safety policy, excavation shoring protocols, emergency evacuation, and PPE standards.',
                'visibility' => AttachmentVisibility::SiteUsers,
                'is_locked' => true,
                'versions' => [
                    [
                        'version_no' => 1,
                        'original_name' => 'CapitalIcon_Site_HSE_Plan_2026.pdf',
                        'stored_name' => 'docs/'.Str::uuid().'.pdf',
                        'storage_disk' => 'public',
                        'storage_path' => 'documents/metro_tower/safety/CapitalIcon_Site_HSE_Plan_2026.pdf',
                        'mime_type' => 'application/pdf',
                        'file_extension' => 'pdf',
                        'file_size' => 6140000,
                        'checksum_sha256' => hash('sha256', 'CapitalIcon_Site_HSE_Plan_2026'),
                        'change_notes' => 'Annual corporate HSE manual with site-specific hazard identification.',
                        'uploaded_by' => $admin->id,
                        'uploaded_at' => now()->subMonths(2),
                    ],
                ],
            ],
            [
                'folder_key' => 'contracts',
                'category_code' => 'contracts',
                'document_number' => 'DOC-MTA-CTR-0501',
                'title' => 'Main Construction Contract Agreement & BOQ Schedule',
                'description' => 'Executed agreement between Client and CapitalIcon Construction Ltd with general and special conditions.',
                'visibility' => AttachmentVisibility::OrganizationUsers,
                'is_locked' => true,
                'versions' => [
                    [
                        'version_no' => 1,
                        'original_name' => 'Metro_Tower_Executed_Contract_BOQ.pdf',
                        'stored_name' => 'docs/'.Str::uuid().'.pdf',
                        'storage_disk' => 'public',
                        'storage_path' => 'documents/metro_tower/contracts/Metro_Tower_Executed_Contract_BOQ.pdf',
                        'mime_type' => 'application/pdf',
                        'file_extension' => 'pdf',
                        'file_size' => 8950000,
                        'checksum_sha256' => hash('sha256', 'Metro_Tower_Executed_Contract_BOQ'),
                        'change_notes' => 'Signed commercial contract document.',
                        'uploaded_by' => $admin->id,
                        'uploaded_at' => now()->subMonths(3),
                    ],
                ],
            ],
        ];

        foreach ($documentsData as $data) {
            $folder = $folders[$data['folder_key']];
            $category = $categories[$data['category_code']] ?? null;
            $versions = $data['versions'];

            $doc = Document::query()->create([
                'site_id' => $site->id,
                'folder_id' => $folder->id,
                'category_id' => $category?->id,
                'document_number' => $data['document_number'],
                'title' => $data['title'],
                'description' => $data['description'],
                'current_version_no' => count($versions),
                'visibility' => $data['visibility'],
                'is_locked' => $data['is_locked'],
                'created_by' => $admin->id,
                'updated_by' => $siteManager->id,
            ]);

            foreach ($versions as $vData) {
                DocumentVersion::query()->create(array_merge($vData, [
                    'document_id' => $doc->id,
                ]));
            }
        }

        $this->command?->info('✅ Document repository folders, documents, and versions seeded.');
    }
}
