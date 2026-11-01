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
        $siteA = Site::query()->where('site_code', 'SITE-MT-A')->first() ?? Site::query()->first();
        $siteB = Site::query()->where('site_code', 'SITE-MT-B')->first() ?? Site::query()->skip(1)->first() ?? $siteA;
        $admin = User::query()->where('email', env('SUPER_ADMIN_EMAIL', 'admin@erp.com'))->first() ?? User::query()->first();
        $siteManager = User::query()->where('email', 'mahmudul.islam@capitalicon.test')->first() ?? $admin;

        if (! $siteA || ! $admin) {
            $this->command?->warn('DocumentRepositorySeeder skipped — site or admin not found.');

            return;
        }

        if (DocumentFolder::query()->exists()) {
            return;
        }

        $categories = DocumentCategory::query()->get()->keyBy('code');

        // -------------------------------------------------------------
        // 1. Folders (10 Structured Folders across sites)
        // -------------------------------------------------------------
        $folders = [
            'mta_arc' => DocumentFolder::query()->create([
                'site_id' => $siteA->id,
                'name' => 'Architectural Drawings',
                'path' => 'Architectural Drawings',
                'created_by' => $admin->id,
            ]),
            'mta_str' => DocumentFolder::query()->create([
                'site_id' => $siteA->id,
                'name' => 'Structural Engineering & BBS',
                'path' => 'Structural Engineering & BBS',
                'created_by' => $admin->id,
            ]),
            'mta_mep' => DocumentFolder::query()->create([
                'site_id' => $siteA->id,
                'name' => 'MEP Coordination',
                'path' => 'MEP Coordination',
                'created_by' => $admin->id,
            ]),
            'mta_hse' => DocumentFolder::query()->create([
                'site_id' => $siteA->id,
                'name' => 'Safety & QA-QC Documents',
                'path' => 'Safety & QA-QC Documents',
                'created_by' => $admin->id,
            ]),
            'mta_ctr' => DocumentFolder::query()->create([
                'site_id' => $siteA->id,
                'name' => 'Contracts & Approvals',
                'path' => 'Contracts & Approvals',
                'created_by' => $admin->id,
            ]),
            'mta_geo' => DocumentFolder::query()->create([
                'site_id' => $siteA->id,
                'name' => 'Geotechnical & Soil Reports',
                'path' => 'Geotechnical & Soil Reports',
                'created_by' => $admin->id,
            ]),
            'mta_mat' => DocumentFolder::query()->create([
                'site_id' => $siteA->id,
                'name' => 'Material Test Reports',
                'path' => 'Material Test Reports',
                'created_by' => $admin->id,
            ]),
            'mta_sub' => DocumentFolder::query()->create([
                'site_id' => $siteA->id,
                'name' => 'Submittals & Shop Drawings',
                'path' => 'Submittals & Shop Drawings',
                'created_by' => $admin->id,
            ]),
            'mtb_fnd' => DocumentFolder::query()->create([
                'site_id' => $siteB->id,
                'name' => 'Foundation & Deep Piling',
                'path' => 'Foundation & Deep Piling',
                'created_by' => $admin->id,
            ]),
            'mtb_gen' => DocumentFolder::query()->create([
                'site_id' => $siteB->id,
                'name' => 'Site General & Permits',
                'path' => 'Site General & Permits',
                'created_by' => $admin->id,
            ]),
        ];

        // -------------------------------------------------------------
        // 2. Controlled Documents & Versions (16 Documents, 24 Versions)
        // -------------------------------------------------------------
        $documentsData = [
            // Doc 1: Architectural General Arrangement Plan (2 versions)
            [
                'site_id' => $siteA->id,
                'folder_key' => 'mta_arc',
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
            // Doc 2: Structural Column Reinforcement Schedule (2 versions)
            [
                'site_id' => $siteA->id,
                'folder_key' => 'mta_str',
                'category_code' => 'technical-documents',
                'document_number' => 'DOC-MTA-STR-0205',
                'title' => 'Basement B1 & Podium Column Reinforcement Schedule (BBS-02)',
                'description' => 'Bar bending schedule and reinforcement detailing for columns C1 to C18 with lap splices.',
                'visibility' => AttachmentVisibility::SiteUsers,
                'is_locked' => false,
                'versions' => [
                    [
                        'version_no' => 1,
                        'original_name' => 'B1_Podium_Column_BBS_Rev1.pdf',
                        'stored_name' => 'docs/'.Str::uuid().'.pdf',
                        'storage_disk' => 'public',
                        'storage_path' => 'documents/metro_tower/structural/B1_Podium_Column_BBS_Rev1.pdf',
                        'mime_type' => 'application/pdf',
                        'file_extension' => 'pdf',
                        'file_size' => 3100000,
                        'checksum_sha256' => hash('sha256', 'B1_Podium_Column_BBS_Rev1'),
                        'change_notes' => 'Initial structural draft submission.',
                        'uploaded_by' => $siteManager->id,
                        'uploaded_at' => now()->subDays(45),
                    ],
                    [
                        'version_no' => 2,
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
            // Doc 3: Raft Foundation Structural Detailing
            [
                'site_id' => $siteA->id,
                'folder_key' => 'mta_str',
                'category_code' => 'drawings',
                'document_number' => 'DOC-MTA-STR-0201',
                'title' => 'Mat Foundation Raft Slab & Thickened Pit Sections (STR-01)',
                'description' => 'Structural drawing for 1500mm thick raft slab, bottom/top rebar mats, and sump depression.',
                'visibility' => AttachmentVisibility::SiteUsers,
                'is_locked' => true,
                'versions' => [
                    [
                        'version_no' => 1,
                        'original_name' => 'Raft_Foundation_STR_01_AFC.pdf',
                        'stored_name' => 'docs/'.Str::uuid().'.pdf',
                        'storage_disk' => 'public',
                        'storage_path' => 'documents/metro_tower/structural/Raft_Foundation_STR_01_AFC.pdf',
                        'mime_type' => 'application/pdf',
                        'file_extension' => 'pdf',
                        'file_size' => 4890000,
                        'checksum_sha256' => hash('sha256', 'Raft_Foundation_STR_01_AFC'),
                        'change_notes' => 'Approved for construction issue by DDC Structural Consultants.',
                        'uploaded_by' => $siteManager->id,
                        'uploaded_at' => now()->subMonths(2),
                    ],
                ],
            ],
            // Doc 4: MEP Substation SLD
            [
                'site_id' => $siteA->id,
                'folder_key' => 'mta_mep',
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
            // Doc 5: HVAC Piping and Chilled Water Scheme
            [
                'site_id' => $siteA->id,
                'folder_key' => 'mta_mep',
                'category_code' => 'drawings',
                'document_number' => 'DOC-MTA-MEP-0305',
                'title' => 'Basement Central HVAC Chilled Water Pipe Routing & Air Handlers',
                'description' => 'Mechanical layout for chilled water primary and secondary supply loops, AHU rooms, and damper locations.',
                'visibility' => AttachmentVisibility::SiteUsers,
                'is_locked' => false,
                'versions' => [
                    [
                        'version_no' => 1,
                        'original_name' => 'HVAC_Chilled_Water_Routing_Rev2.dwg',
                        'stored_name' => 'docs/'.Str::uuid().'.dwg',
                        'storage_disk' => 'public',
                        'storage_path' => 'documents/metro_tower/mep/HVAC_Chilled_Water_Routing_Rev2.dwg',
                        'mime_type' => 'application/acad',
                        'file_extension' => 'dwg',
                        'file_size' => 6700000,
                        'checksum_sha256' => hash('sha256', 'HVAC_Chilled_Water_Routing_Rev2'),
                        'change_notes' => 'Coordinated with fire hydrant sprinkler pipe drops.',
                        'uploaded_by' => $siteManager->id,
                        'uploaded_at' => now()->subDays(18),
                    ],
                ],
            ],
            // Doc 6: Plumbing Drainage Riser Schematics
            [
                'site_id' => $siteA->id,
                'folder_key' => 'mta_mep',
                'category_code' => 'technical-documents',
                'document_number' => 'DOC-MTA-MEP-0310',
                'title' => 'Sanitary Sewerage, Storm Water & Vent Riser Stacks Schematic',
                'description' => 'Plumbing isometric detailing 110mm soil stacks, grease trap connections, and roof rainwater heads.',
                'visibility' => AttachmentVisibility::SiteUsers,
                'is_locked' => false,
                'versions' => [
                    [
                        'version_no' => 1,
                        'original_name' => 'Plumbing_Drainage_Isometric_Rev1.pdf',
                        'stored_name' => 'docs/'.Str::uuid().'.pdf',
                        'storage_disk' => 'public',
                        'storage_path' => 'documents/metro_tower/mep/Plumbing_Drainage_Isometric_Rev1.pdf',
                        'mime_type' => 'application/pdf',
                        'file_extension' => 'pdf',
                        'file_size' => 2450000,
                        'checksum_sha256' => hash('sha256', 'Plumbing_Drainage_Isometric_Rev1'),
                        'change_notes' => 'Approved by MEP project consultant.',
                        'uploaded_by' => $siteManager->id,
                        'uploaded_at' => now()->subDays(25),
                    ],
                ],
            ],
            // Doc 7: Corporate Site HSE Plan 2026
            [
                'site_id' => $siteA->id,
                'folder_key' => 'mta_hse',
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
            // Doc 8: Fire Safety & Emergency Response Plan
            [
                'site_id' => $siteA->id,
                'folder_key' => 'mta_hse',
                'category_code' => 'safety-documents',
                'document_number' => 'DOC-MTA-HSE-0405',
                'title' => 'Fire Hazard Control & Site Emergency Evacuation Plan',
                'description' => 'Designated muster points, siren alert codes, fire extinguisher layout, and first aid warden roster.',
                'visibility' => AttachmentVisibility::SiteUsers,
                'is_locked' => true,
                'versions' => [
                    [
                        'version_no' => 1,
                        'original_name' => 'Emergency_Evacuation_Plan_Rev1.pdf',
                        'stored_name' => 'docs/'.Str::uuid().'.pdf',
                        'storage_disk' => 'public',
                        'storage_path' => 'documents/metro_tower/safety/Emergency_Evacuation_Plan_Rev1.pdf',
                        'mime_type' => 'application/pdf',
                        'file_extension' => 'pdf',
                        'file_size' => 3800000,
                        'checksum_sha256' => hash('sha256', 'Emergency_Evacuation_Plan_Rev1'),
                        'change_notes' => 'Approved by Bangladesh Fire Service & Civil Defence authority.',
                        'uploaded_by' => $admin->id,
                        'uploaded_at' => now()->subMonths(2),
                    ],
                ],
            ],
            // Doc 9: Main Construction Contract Agreement
            [
                'site_id' => $siteA->id,
                'folder_key' => 'mta_ctr',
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
            // Doc 10: Contract Variation Order Register
            [
                'site_id' => $siteA->id,
                'folder_key' => 'mta_ctr',
                'category_code' => 'contracts',
                'document_number' => 'DOC-MTA-CTR-0505',
                'title' => 'Client Variation Order Register & VO-01 Approval Notice',
                'description' => 'Approved VO-01 for additional deep secant pile shoring along the eastern boundary line.',
                'visibility' => AttachmentVisibility::OrganizationUsers,
                'is_locked' => true,
                'versions' => [
                    [
                        'version_no' => 1,
                        'original_name' => 'Variation_Order_VO_01_Signed.pdf',
                        'stored_name' => 'docs/'.Str::uuid().'.pdf',
                        'storage_disk' => 'public',
                        'storage_path' => 'documents/metro_tower/contracts/Variation_Order_VO_01_Signed.pdf',
                        'mime_type' => 'application/pdf',
                        'file_extension' => 'pdf',
                        'file_size' => 1850000,
                        'checksum_sha256' => hash('sha256', 'Variation_Order_VO_01_Signed'),
                        'change_notes' => 'Countersigned by client project director and lead architect.',
                        'uploaded_by' => $admin->id,
                        'uploaded_at' => now()->subMonth(),
                    ],
                ],
            ],
            // Doc 11: Geotechnical Soil Investigation Report (2 versions)
            [
                'site_id' => $siteA->id,
                'folder_key' => 'mta_geo',
                'category_code' => 'technical-documents',
                'document_number' => 'DOC-MTA-GEO-0601',
                'title' => 'Geotechnical Subsoil Investigation & SPT Boring Log Report',
                'description' => 'Comprehensive soil report detailing 6 boreholes to 50m depth, SPT N-values, and bearing capacity analysis.',
                'visibility' => AttachmentVisibility::SiteUsers,
                'is_locked' => true,
                'versions' => [
                    [
                        'version_no' => 1,
                        'original_name' => 'Soil_Report_Preliminary_Draft.pdf',
                        'stored_name' => 'docs/'.Str::uuid().'.pdf',
                        'storage_disk' => 'public',
                        'storage_path' => 'documents/metro_tower/geo/Soil_Report_Preliminary_Draft.pdf',
                        'mime_type' => 'application/pdf',
                        'file_extension' => 'pdf',
                        'file_size' => 7200000,
                        'checksum_sha256' => hash('sha256', 'Soil_Report_Preliminary_Draft'),
                        'change_notes' => 'Preliminary bore log field results.',
                        'uploaded_by' => $admin->id,
                        'uploaded_at' => now()->subMonths(4),
                    ],
                    [
                        'version_no' => 2,
                        'original_name' => 'BUET_Certified_Final_Soil_Report.pdf',
                        'stored_name' => 'docs/'.Str::uuid().'.pdf',
                        'storage_disk' => 'public',
                        'storage_path' => 'documents/metro_tower/geo/BUET_Certified_Final_Soil_Report.pdf',
                        'mime_type' => 'application/pdf',
                        'file_extension' => 'pdf',
                        'file_size' => 9450000,
                        'checksum_sha256' => hash('sha256', 'BUET_Certified_Final_Soil_Report'),
                        'change_notes' => 'Final BUET certified soil report with pile settlement calculations.',
                        'uploaded_by' => $admin->id,
                        'uploaded_at' => now()->subMonths(3),
                    ],
                ],
            ],
            // Doc 12: Concrete Mix Design & Compressive Strength Test Results (2 versions)
            [
                'site_id' => $siteA->id,
                'folder_key' => 'mta_mat',
                'category_code' => 'technical-documents',
                'document_number' => 'DOC-MTA-MAT-0701',
                'title' => 'Concrete Mix Design C35/45 & 28-Day Strength Test Certificates',
                'description' => 'Laboratory trial mix proportions, water-cement ratios, slump retention tests, and 28-day cube break tests.',
                'visibility' => AttachmentVisibility::SiteUsers,
                'is_locked' => false,
                'versions' => [
                    [
                        'version_no' => 1,
                        'original_name' => 'Mix_Design_Trial_C35_Proportions.pdf',
                        'stored_name' => 'docs/'.Str::uuid().'.pdf',
                        'storage_disk' => 'public',
                        'storage_path' => 'documents/metro_tower/mat/Mix_Design_Trial_C35_Proportions.pdf',
                        'mime_type' => 'application/pdf',
                        'file_extension' => 'pdf',
                        'file_size' => 2100000,
                        'checksum_sha256' => hash('sha256', 'Mix_Design_Trial_C35_Proportions'),
                        'change_notes' => 'Initial laboratory batch trial.',
                        'uploaded_by' => $siteManager->id,
                        'uploaded_at' => now()->subMonths(2),
                    ],
                    [
                        'version_no' => 2,
                        'original_name' => 'Concrete_28Day_Cube_Test_Certificates.pdf',
                        'stored_name' => 'docs/'.Str::uuid().'.pdf',
                        'storage_disk' => 'public',
                        'storage_path' => 'documents/metro_tower/mat/Concrete_28Day_Cube_Test_Certificates.pdf',
                        'mime_type' => 'application/pdf',
                        'file_extension' => 'pdf',
                        'file_size' => 3450000,
                        'checksum_sha256' => hash('sha256', 'Concrete_28Day_Cube_Test_Certificates'),
                        'change_notes' => '28-day strength exceeded 42 MPa required benchmark.',
                        'uploaded_by' => $siteManager->id,
                        'uploaded_at' => now()->subDays(12),
                    ],
                ],
            ],
            // Doc 13: Steel Rebar Tensile & Bend Test Certificates
            [
                'site_id' => $siteA->id,
                'folder_key' => 'mta_mat',
                'category_code' => 'technical-documents',
                'document_number' => 'DOC-MTA-MAT-0705',
                'title' => 'BSRM & AKS 500W Rebar Mill Test Certificates (Lots 2026-A & B)',
                'description' => 'Yield strength, ultimate tensile strength, elongation percentage, and chemical composition batch reports.',
                'visibility' => AttachmentVisibility::SiteUsers,
                'is_locked' => false,
                'versions' => [
                    [
                        'version_no' => 1,
                        'original_name' => 'Rebar_Mill_Test_Certificates_LotAB.pdf',
                        'stored_name' => 'docs/'.Str::uuid().'.pdf',
                        'storage_disk' => 'public',
                        'storage_path' => 'documents/metro_tower/mat/Rebar_Mill_Test_Certificates_LotAB.pdf',
                        'mime_type' => 'application/pdf',
                        'file_extension' => 'pdf',
                        'file_size' => 4120000,
                        'checksum_sha256' => hash('sha256', 'Rebar_Mill_Test_Certificates_LotAB'),
                        'change_notes' => 'Tested in accordance with BDS ISO 6935-2 standards.',
                        'uploaded_by' => $siteManager->id,
                        'uploaded_at' => now()->subDays(22),
                    ],
                ],
            ],
            // Doc 14: Curtain Wall Facade Shop Drawings
            [
                'site_id' => $siteA->id,
                'folder_key' => 'mta_sub',
                'category_code' => 'drawings',
                'document_number' => 'DOC-MTA-SUB-0801',
                'title' => 'Unitized Glass Curtain Wall System & Bracket Fixing Shop Drawing',
                'description' => 'Structural silicon glazing, thermal break mullion anchors, and wind load engineering calculations.',
                'visibility' => AttachmentVisibility::SiteUsers,
                'is_locked' => false,
                'versions' => [
                    [
                        'version_no' => 1,
                        'original_name' => 'Curtain_Wall_Shop_Drawing_Rev0.pdf',
                        'stored_name' => 'docs/'.Str::uuid().'.pdf',
                        'storage_disk' => 'public',
                        'storage_path' => 'documents/metro_tower/submittals/Curtain_Wall_Shop_Drawing_Rev0.pdf',
                        'mime_type' => 'application/pdf',
                        'file_extension' => 'pdf',
                        'file_size' => 8400000,
                        'checksum_sha256' => hash('sha256', 'Curtain_Wall_Shop_Drawing_Rev0'),
                        'change_notes' => 'Submitted by facade specialist subcontractor for consultant review.',
                        'uploaded_by' => $siteManager->id,
                        'uploaded_at' => now()->subDays(10),
                    ],
                ],
            ],
            // Doc 15: Metro Tower Beta - Bored Piling Layout Plan (2 versions)
            [
                'site_id' => $siteB->id,
                'folder_key' => 'mtb_fnd',
                'category_code' => 'drawings',
                'document_number' => 'DOC-MTB-FND-0101',
                'title' => 'Sector 9 Deep Foundation Bored Piling Coordinate & Depth Layout',
                'description' => 'Setting out plan for 60 bored cast-in-situ piles of 600mm and 800mm diameter to 38m depth.',
                'visibility' => AttachmentVisibility::SiteUsers,
                'is_locked' => true,
                'versions' => [
                    [
                        'version_no' => 1,
                        'original_name' => 'Sector9_Piling_Layout_Rev1.pdf',
                        'stored_name' => 'docs/'.Str::uuid().'.pdf',
                        'storage_disk' => 'public',
                        'storage_path' => 'documents/metro_tower_b/piling/Sector9_Piling_Layout_Rev1.pdf',
                        'mime_type' => 'application/pdf',
                        'file_extension' => 'pdf',
                        'file_size' => 3800000,
                        'checksum_sha256' => hash('sha256', 'Sector9_Piling_Layout_Rev1'),
                        'change_notes' => 'Initial piling layout grid coordinates.',
                        'uploaded_by' => $siteManager->id,
                        'uploaded_at' => now()->subMonths(2),
                    ],
                    [
                        'version_no' => 2,
                        'original_name' => 'Sector9_Piling_Layout_Rev2_Final.pdf',
                        'stored_name' => 'docs/'.Str::uuid().'.pdf',
                        'storage_disk' => 'public',
                        'storage_path' => 'documents/metro_tower_b/piling/Sector9_Piling_Layout_Rev2_Final.pdf',
                        'mime_type' => 'application/pdf',
                        'file_extension' => 'pdf',
                        'file_size' => 4100000,
                        'checksum_sha256' => hash('sha256', 'Sector9_Piling_Layout_Rev2_Final'),
                        'change_notes' => 'Adjusted pile coordinates along north retaining boundary.',
                        'uploaded_by' => $siteManager->id,
                        'uploaded_at' => now()->subDays(15),
                    ],
                ],
            ],
            // Doc 16: Metro Tower Beta - RAJUK Construction Permit & Clearance
            [
                'site_id' => $siteB->id,
                'folder_key' => 'mtb_gen',
                'category_code' => 'contracts',
                'document_number' => 'DOC-MTB-GEN-0201',
                'title' => 'RAJUK Approved Building Plan & Construction Clearance Permit',
                'description' => 'Official building construction approval permit issued by Capital Development Authority (RAJUK).',
                'visibility' => AttachmentVisibility::OrganizationUsers,
                'is_locked' => true,
                'versions' => [
                    [
                        'version_no' => 1,
                        'original_name' => 'RAJUK_Approval_Permit_2026.pdf',
                        'stored_name' => 'docs/'.Str::uuid().'.pdf',
                        'storage_disk' => 'public',
                        'storage_path' => 'documents/metro_tower_b/general/RAJUK_Approval_Permit_2026.pdf',
                        'mime_type' => 'application/pdf',
                        'file_extension' => 'pdf',
                        'file_size' => 5600000,
                        'checksum_sha256' => hash('sha256', 'RAJUK_Approval_Permit_2026'),
                        'change_notes' => 'Statutory construction permit document.',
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
                'site_id' => $data['site_id'],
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

        $this->command?->info('✅ Document repository seeded: 10 folders, 16 documents, 23 versions.');
    }
}
