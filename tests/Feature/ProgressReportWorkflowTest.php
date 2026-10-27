<?php

use App\Enums\ConstructionRole;
use App\Enums\ProgressReportPeriodType;
use App\Enums\ProgressReportStatus;
use App\Http\Middleware\CheckPermission;
use App\Models\ProgressReport;
use App\Models\Project;
use App\Models\Role;
use App\Models\Site;
use App\Models\User;
use App\Models\UserSiteAccess;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware(CheckPermission::class);
});

it('allows a supervisor to edit only their own draft or returned reports', function () {
    $supervisor = makeUserWithRole(ConstructionRole::Supervisor);
    $otherSupervisor = makeUserWithRole(ConstructionRole::Supervisor);
    $site = makeAccessibleSiteFor($supervisor);

    UserSiteAccess::query()->create([
        'user_id' => $otherSupervisor->id,
        'site_id' => $site->id,
        'assigned_by' => $supervisor->id,
    ]);

    $ownDraft = makeProgressReport($site, $supervisor, ProgressReportStatus::Draft);
    $otherDraft = makeProgressReport($site, $otherSupervisor, ProgressReportStatus::Draft);
    $submitted = makeProgressReport($site, $supervisor, ProgressReportStatus::Submitted);

    $payload = [
        'site_id' => $site->id,
        'period_type' => ProgressReportPeriodType::Daily->value,
        'report_date' => now()->toDateString(),
        'summary' => 'Updated by owner',
    ];

    $this->actingAs($supervisor)
        ->put(route('admin.progress-reports.update', $ownDraft), $payload)
        ->assertRedirect();

    expect($ownDraft->fresh()->summary)->toBe('Updated by owner');

    $this->actingAs($supervisor)
        ->put(route('admin.progress-reports.update', $otherDraft), $payload)
        ->assertNotFound();

    $this->actingAs($supervisor)
        ->put(route('admin.progress-reports.update', $submitted), $payload)
        ->assertForbidden();
});

it('hides draft reports from site managers but allows review actions on submitted reports', function () {
    $manager = makeUserWithRole(ConstructionRole::SiteManager);
    $author = makeUserWithRole(ConstructionRole::Supervisor);
    $site = makeAccessibleSiteFor($manager, $author);

    $draft = makeProgressReport($site, $author, ProgressReportStatus::Draft);
    $submitted = makeProgressReport($site, $author, ProgressReportStatus::Submitted);

    $this->actingAs($manager)
        ->get(route('admin.progress-reports.show', $draft))
        ->assertNotFound();

    $this->actingAs($manager)
        ->patch(route('admin.progress-reports.review', $submitted))
        ->assertRedirect();

    expect($submitted->fresh()->status)->toBe(ProgressReportStatus::UnderReview)
        ->and($submitted->fresh()->reviewed_by)->toBe($manager->id)
        ->and($submitted->fresh()->reviewed_at)->not->toBeNull();
});

it('records return remarks and allows final approval by site manager', function () {
    $manager = makeUserWithRole(ConstructionRole::SiteManager);
    $author = makeUserWithRole(ConstructionRole::SiteOfficeAdmin);
    $site = makeAccessibleSiteFor($manager, $author);

    $submitted = makeProgressReport($site, $author, ProgressReportStatus::Submitted);

    $this->actingAs($manager)
        ->patch(route('admin.progress-reports.return', $submitted), [
            'remarks' => 'Please correct the progress percentage and add missing remarks.',
        ])
        ->assertRedirect();

    $returned = $submitted->fresh();

    expect($returned->status)->toBe(ProgressReportStatus::Returned)
        ->and($returned->returned_by)->toBe($manager->id)
        ->and($returned->statusHistories()->latest('id')->first()?->remarks)->toBe('Please correct the progress percentage and add missing remarks.');

    $reviewed = makeProgressReport($site, $author, ProgressReportStatus::UnderReview, [
        'submitted_by' => $author->id,
        'submitted_at' => now()->subHour(),
        'reviewed_by' => $manager->id,
        'reviewed_at' => now()->subMinutes(30),
    ]);

    $this->actingAs($manager)
        ->patch(route('admin.progress-reports.approve', $reviewed), [
            'remarks' => 'Approved after review.',
        ])
        ->assertRedirect();

    expect($reviewed->fresh()->status)->toBe(ProgressReportStatus::Approved)
        ->and($reviewed->fresh()->approved_by)->toBe($manager->id)
        ->and($reviewed->fresh()->approved_at)->not->toBeNull();
});

function makeUserWithRole(ConstructionRole $role): User
{
    $user = User::factory()->create();

    Role::query()->firstOrCreate([
        'name' => $role->value,
        'guard_name' => 'web',
    ]);

    $user->assignRole($role->value);

    return $user;
}

function makeAccessibleSiteFor(User ...$users): Site
{
    $owner = $users[0];

    $project = Project::query()->create([
        'project_code' => 'PRJ-'.str_pad((string) random_int(1, 999), 3, '0', STR_PAD_LEFT),
        'project_name' => 'Progress Workflow Project '.Str::upper(Str::random(4)),
        'project_description' => 'Workflow test project',
        'created_by' => $owner->id,
    ]);

    $site = Site::query()->create([
        'project_id' => $project->id,
        'site_code' => 'SITE-'.str_pad((string) random_int(1, 999), 3, '0', STR_PAD_LEFT),
        'site_name' => 'Workflow Site '.Str::upper(Str::random(4)),
        'site_address' => 'Dhaka',
        'created_by' => $owner->id,
    ]);

    foreach ($users as $user) {
        UserSiteAccess::query()->create([
            'user_id' => $user->id,
            'site_id' => $site->id,
            'assigned_by' => $owner->id,
        ]);
    }

    return $site;
}

function makeProgressReport(Site $site, User $author, ProgressReportStatus $status, array $overrides = []): ProgressReport
{
    return ProgressReport::query()->create(array_merge([
        'site_id' => $site->id,
        'report_number' => 'PR-'.Str::upper(Str::random(10)),
        'report_family_uuid' => (string) Str::uuid(),
        'revision_number' => 1,
        'period_type' => ProgressReportPeriodType::Daily->value,
        'report_date' => now()->toDateString(),
        'summary' => 'Test progress report',
        'progress_percentage' => 45.50,
        'status' => $status->value,
        'created_by' => $author->id,
    ], $overrides));
}
