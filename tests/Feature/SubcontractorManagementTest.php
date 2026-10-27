<?php

use App\Enums\ConstructionRole;
use App\Enums\RecordStatus;
use App\Enums\SubcontractorContractStatus;
use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\DemoModeMiddleware;
use App\Models\Project;
use App\Models\Role;
use App\Models\Site;
use App\Models\Subcontractor;
use App\Models\SubcontractorContract;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([CheckPermission::class, DemoModeMiddleware::class]);
});

function makeSubcontractorUser(ConstructionRole $role): User
{
    $user = User::factory()->create();
    Role::query()->firstOrCreate(['name' => $role->value, 'guard_name' => 'web']);
    $user->assignRole($role->value);

    return $user;
}

function makeSubcontractorSite(User $owner): Site
{
    $project = Project::query()->create([
        'project_code' => 'SC-PRJ-'.Str::upper(Str::random(4)),
        'project_name' => 'SC Project '.Str::upper(Str::random(4)),
        'project_description' => 'Subcontractor test project',
        'created_by' => $owner->id,
    ]);

    return Site::query()->create([
        'project_id' => $project->id,
        'site_code' => 'SC-SITE-'.Str::upper(Str::random(4)),
        'site_name' => 'SC Site '.Str::upper(Str::random(4)),
        'site_address' => 'Nairobi',
        'created_by' => $owner->id,
    ]);
}

it('creates a subcontractor through the controller', function () {
    $admin = makeSubcontractorUser(ConstructionRole::SuperAdministrator);

    $response = $this->actingAs($admin)->post(route('admin.subcontractors.subcontractors.store'), [
        'subcontractor_code' => 'SC-001',
        'name' => 'Acme Builders Ltd',
        'type' => 'company',
        'contact_person' => 'John Doe',
        'phone' => '0712345678',
        'email' => 'john@acme.test',
        'kra_pin' => 'A123456789Z',
        'id_passport_no' => '12345678',
        'is_vat_registered' => '1',
        'status' => 'active',
    ]);

    $response->assertRedirect(route('admin.subcontractors.subcontractors.index'));

    $subcontractor = Subcontractor::firstOrFail();
    expect($subcontractor->name)->toBe('Acme Builders Ltd');
    expect($subcontractor->is_vat_registered)->toBeTrue();
    expect($subcontractor->kra_pin)->toBe('A123456789Z');
    expect($subcontractor->created_by)->toBe($admin->id);
});

it('creates a contract and auto-computes retention release date 90 days after end date', function () {
    $admin = makeSubcontractorUser(ConstructionRole::SuperAdministrator);
    $site = makeSubcontractorSite($admin);

    $subcontractor = Subcontractor::create([
        'subcontractor_code' => 'SC-100',
        'name' => 'Beta Contractors',
        'type' => 'individual',
        'status' => 'active',
    ]);

    $response = $this->actingAs($admin)->post(route('admin.subcontractors.contracts.store'), [
        'subcontractor_id' => $subcontractor->id,
        'site_id' => $site->id,
        'title' => 'Block A masonry',
        'scope_description' => 'Masonry works for block A',
        'contract_value' => '1000000',
        'retention_percent' => '10',
        'withholding_percent' => '3',
        'advance_amount' => '100000',
        'start_date' => '2026-01-01',
        'end_date' => '2026-06-30',
        'status' => SubcontractorContractStatus::Active->value,
    ]);

    $response->assertRedirect(route('admin.subcontractors.contracts.index'));

    $contract = SubcontractorContract::firstOrFail();
    expect($contract->contract_number)->toStartWith('SCT-');
    expect($contract->retention_release_date->toDateString())->toBe('2026-09-28'); // 2026-06-30 + 90 days
    expect((float) $contract->contract_value)->toBe(1000000.0);
});
