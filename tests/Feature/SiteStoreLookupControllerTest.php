<?php

use App\Models\Project;
use App\Models\Site;
use App\Models\SiteStore;
use App\Models\User;
use App\Models\UserSiteAccess;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns only stores for the requested accessible site', function () {
    $user = User::factory()->create();

    $project = Project::query()->create([
        'project_code' => 'PRJ-001',
        'project_name' => 'Test Project',
        'project_description' => 'Project for dependent store lookup',
        'created_by' => $user->id,
    ]);

    $site = Site::query()->create([
        'project_id' => $project->id,
        'site_code' => 'SITE-001',
        'site_name' => 'Main Site',
        'site_address' => 'Dhaka',
        'created_by' => $user->id,
    ]);

    $otherSite = Site::query()->create([
        'project_id' => $project->id,
        'site_code' => 'SITE-002',
        'site_name' => 'Other Site',
        'site_address' => 'Chattogram',
        'created_by' => $user->id,
    ]);

    UserSiteAccess::query()->create([
        'user_id' => $user->id,
        'site_id' => $site->id,
        'assigned_by' => $user->id,
    ]);

    $firstStore = SiteStore::query()->create([
        'site_id' => $site->id,
        'store_code' => 'STR-001',
        'store_name' => 'Central Store',
    ]);

    $secondStore = SiteStore::query()->create([
        'site_id' => $site->id,
        'store_code' => 'STR-002',
        'store_name' => 'Secondary Store',
    ]);

    SiteStore::query()->create([
        'site_id' => $otherSite->id,
        'store_code' => 'STR-003',
        'store_name' => 'Foreign Store',
    ]);

    $response = $this
        ->actingAs($user)
        ->getJson(route('admin.lookups.site-stores', ['site_id' => $site->id]));

    $response
        ->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Stores fetched successfully.',
        ])
        ->assertJsonCount(2, 'data')
        ->assertJsonFragment([
            'id' => $firstStore->id,
            'text' => 'Central Store (STR-001)',
        ])
        ->assertJsonFragment([
            'id' => $secondStore->id,
            'text' => 'Secondary Store (STR-002)',
        ])
        ->assertJsonMissing([
            'text' => 'Foreign Store (STR-003)',
        ]);
});

it('rejects inaccessible sites', function () {
    $user = User::factory()->create();

    $project = Project::query()->create([
        'project_code' => 'PRJ-010',
        'project_name' => 'Restricted Project',
        'project_description' => 'Project for authorization test',
        'created_by' => $user->id,
    ]);

    $site = Site::query()->create([
        'project_id' => $project->id,
        'site_code' => 'SITE-010',
        'site_name' => 'Restricted Site',
        'site_address' => 'Sylhet',
        'created_by' => $user->id,
    ]);

    $response = $this
        ->actingAs($user)
        ->getJson(route('admin.lookups.site-stores', ['site_id' => $site->id]));

    $response
        ->assertForbidden()
        ->assertJson([
            'success' => false,
            'message' => 'You do not have access to the selected site.',
        ]);
});

it('validates the site id query parameter', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->getJson(route('admin.lookups.site-stores'));

    $response
        ->assertUnprocessable()
        ->assertJson([
            'success' => false,
            'message' => 'A valid site is required.',
        ])
        ->assertJsonValidationErrors(['site_id']);
});
