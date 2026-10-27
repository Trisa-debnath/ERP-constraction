<?php

use App\Enums\ApprovalRequestStatus;
use App\Enums\ApprovalRequestStepStatus;
use App\Enums\ApprovalStepApproverType;
use App\Enums\ConstructionRole;
use App\Enums\MaterialTransferStatus;
use App\Enums\RecordStatus;
use App\Http\Middleware\CheckPermission;
use App\Models\ApprovalRequest;
use App\Models\ApprovalRequestStep;
use App\Models\ApprovalWorkflow;
use App\Models\ApprovalWorkflowStep;
use App\Models\Material;
use App\Models\MaterialTransfer;
use App\Models\MaterialTransferItem;
use App\Models\Project;
use App\Models\Role;
use App\Models\Site;
use App\Models\SiteMaterialStock;
use App\Models\SiteStore;
use App\Models\UnitOfMeasure;
use App\Models\User;
use App\Models\UserSiteAccess;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware(CheckPermission::class);
});

it('allows only inventory managers or super administrators to approve material transfers', function () {
    $requester = makeConstructionUser(ConstructionRole::Supervisor);
    $inventoryManager = makeConstructionUser(ConstructionRole::InventoryManager);
    $siteManager = makeConstructionUser(ConstructionRole::SiteManager);
    $superAdmin = makeConstructionUser(ConstructionRole::SuperAdministrator);

    [$sourceSite, $sourceStore] = makeSiteWithStore($requester, 'SRC');
    [$destinationSite, $destinationStore] = makeSiteWithStore($requester, 'DST');

    grantSiteAccess([$requester, $inventoryManager, $siteManager, $superAdmin], $sourceSite, $requester);
    grantSiteAccess([$requester, $inventoryManager, $siteManager, $superAdmin], $destinationSite, $requester);

    $material = makeMaterial();
    $transfer = makePendingTransfer($requester, $sourceSite, $sourceStore, $destinationSite, $destinationStore, $material);
    attachInventoryApprovalStep($transfer, $requester);

    $payload = [
        'remarks' => 'Approval checked.',
        'items' => [[
            'material_transfer_item_id' => $transfer->items()->firstOrFail()->id,
            'quantity_approved' => '4.000',
            'remarks' => 'Approved for dispatch',
        ]],
    ];

    $this->actingAs($siteManager)
        ->patch(route('admin.material-transfers.approve', $transfer), $payload)
        ->assertSessionHasErrors('approval');

    expect($transfer->fresh()->status)->toBe(MaterialTransferStatus::Pending);

    $this->actingAs($superAdmin)
        ->patch(route('admin.material-transfers.approve', $transfer), $payload)
        ->assertRedirect();

    $approvedTransfer = $transfer->fresh();

    expect($approvedTransfer->status)->toBe(MaterialTransferStatus::Approved)
        ->and($approvedTransfer->approved_by)->toBe($superAdmin->id)
        ->and($approvedTransfer->approved_at)->not->toBeNull()
        ->and($approvedTransfer->items()->firstOrFail()->quantity_approved)->toBe('4.000');
});

it('allows only inventory managers to dispatch approved transfers', function () {
    $requester = makeConstructionUser(ConstructionRole::Supervisor);
    $inventoryManager = makeConstructionUser(ConstructionRole::InventoryManager);
    $superAdmin = makeConstructionUser(ConstructionRole::SuperAdministrator);

    [$sourceSite, $sourceStore] = makeSiteWithStore($requester, 'SRC');
    [$destinationSite, $destinationStore] = makeSiteWithStore($requester, 'DST');

    grantSiteAccess([$requester, $inventoryManager, $superAdmin], $sourceSite, $requester);
    grantSiteAccess([$requester, $inventoryManager, $superAdmin], $destinationSite, $requester);

    $material = makeMaterial();
    $transfer = makeApprovedTransfer($requester, $inventoryManager, $sourceSite, $sourceStore, $destinationSite, $destinationStore, $material);

    SiteMaterialStock::query()->create([
        'site_id' => $sourceSite->id,
        'store_id' => $sourceStore->id,
        'material_id' => $material->id,
        'quantity_on_hand' => '10.000',
        'quantity_reserved' => '0.000',
        'reorder_level' => '0.000',
        'maximum_stock_level' => null,
        'average_cost' => '0.0000',
    ]);

    $payload = [
        'action_token' => (string) Str::uuid(),
        'remarks' => 'Dispatch first lot.',
        'items' => [[
            'material_transfer_item_id' => $transfer->items()->firstOrFail()->id,
            'quantity_dispatched' => '2.000',
            'remarks' => 'Loaded for transit',
        ]],
    ];

    $this->actingAs($superAdmin)
        ->patch(route('admin.material-transfers.dispatch', $transfer), $payload)
        ->assertSessionHasErrors('approval');

    expect($transfer->fresh()->status)->toBe(MaterialTransferStatus::Approved)
        ->and($transfer->fresh()->dispatched_by)->toBeNull();

    $payload['action_token'] = (string) Str::uuid();

    $this->actingAs($inventoryManager)
        ->patch(route('admin.material-transfers.dispatch', $transfer), $payload)
        ->assertRedirect();

    $dispatchedTransfer = $transfer->fresh();

    expect($dispatchedTransfer->status)->toBe(MaterialTransferStatus::InTransit)
        ->and($dispatchedTransfer->dispatched_by)->toBe($inventoryManager->id)
        ->and($dispatchedTransfer->items()->firstOrFail()->quantity_dispatched)->toBe('2.000');
});

it('allows drafting a material transfer within the same site when stores are different', function () {
    $requester = makeConstructionUser(ConstructionRole::Supervisor);

    [$site, $sourceStore] = makeSiteWithStore($requester, 'ONS');
    $destinationStore = SiteStore::query()->create([
        'site_id' => $site->id,
        'store_code' => 'ONS-STR-'.Str::upper(Str::random(4)),
        'store_name' => 'ONS Store '.Str::upper(Str::random(4)),
        'status' => RecordStatus::Active->value,
    ]);

    grantSiteAccess([$requester], $site, $requester);

    $material = makeMaterial();

    $payload = [
        'source_site_id' => $site->id,
        'source_store_id' => $sourceStore->id,
        'destination_site_id' => $site->id,
        'destination_store_id' => $destinationStore->id,
        'transfer_date' => now()->toDateString(),
        'remarks' => 'Transfer between stores in one site',
        'items' => [[
            'material_id' => $material->id,
            'quantity_requested' => '3.000',
            'remarks' => 'Move to secondary store',
        ]],
    ];

    $this->actingAs($requester)
        ->post(route('admin.material-transfers.store'), $payload)
        ->assertRedirect();

    $transfer = MaterialTransfer::query()->latest('id')->first();

    expect($transfer)->not->toBeNull()
        ->and($transfer->source_site_id)->toBe($site->id)
        ->and($transfer->destination_site_id)->toBe($site->id)
        ->and($transfer->source_store_id)->toBe($sourceStore->id)
        ->and($transfer->destination_store_id)->toBe($destinationStore->id)
        ->and($transfer->status)->toBe(MaterialTransferStatus::Draft);
});

function makeConstructionUser(ConstructionRole $role): User
{
    $user = User::factory()->create();

    Role::query()->firstOrCreate([
        'name' => $role->value,
        'guard_name' => 'web',
    ]);

    $user->assignRole($role->value);

    return $user;
}

function makeSiteWithStore(User $owner, string $prefix): array
{
    $project = Project::query()->create([
        'project_code' => $prefix.'-PRJ-'.Str::upper(Str::random(4)),
        'project_name' => $prefix.' Project '.Str::upper(Str::random(4)),
        'project_description' => 'Material transfer workflow test project',
        'created_by' => $owner->id,
    ]);

    $site = Site::query()->create([
        'project_id' => $project->id,
        'site_code' => $prefix.'-SITE-'.Str::upper(Str::random(4)),
        'site_name' => $prefix.' Site '.Str::upper(Str::random(4)),
        'site_address' => 'Dhaka',
        'created_by' => $owner->id,
    ]);

    $store = SiteStore::query()->create([
        'site_id' => $site->id,
        'store_code' => $prefix.'-STR-'.Str::upper(Str::random(4)),
        'store_name' => $prefix.' Store '.Str::upper(Str::random(4)),
        'status' => RecordStatus::Active->value,
    ]);

    return [$site, $store];
}

function grantSiteAccess(array $users, Site $site, User $assignedBy): void
{
    foreach ($users as $user) {
        UserSiteAccess::query()->create([
            'user_id' => $user->id,
            'site_id' => $site->id,
            'assigned_by' => $assignedBy->id,
        ]);
    }
}

function makeMaterial(): Material
{
    $unit = UnitOfMeasure::query()->create([
        'name' => 'Piece '.Str::upper(Str::random(4)),
        'symbol' => 'PC'.Str::upper(Str::random(2)),
        'precision_scale' => 3,
        'status' => RecordStatus::Active->value,
    ]);

    return Material::query()->create([
        'material_code' => 'MAT-'.Str::upper(Str::random(6)),
        'material_name' => 'Transfer Material '.Str::upper(Str::random(4)),
        'unit_id' => $unit->id,
        'default_reorder_level' => '0.000',
        'purchase_cost' => '0.0000',
        'status' => RecordStatus::Active->value,
    ]);
}

function makePendingTransfer(
    User $requester,
    Site $sourceSite,
    SiteStore $sourceStore,
    Site $destinationSite,
    SiteStore $destinationStore,
    Material $material
): MaterialTransfer {
    $transfer = MaterialTransfer::query()->create([
        'transfer_number' => 'MTR-'.Str::upper(Str::random(8)),
        'source_site_id' => $sourceSite->id,
        'source_store_id' => $sourceStore->id,
        'destination_site_id' => $destinationSite->id,
        'destination_store_id' => $destinationStore->id,
        'requested_by' => $requester->id,
        'submitted_at' => now(),
        'status' => MaterialTransferStatus::Pending->value,
        'remarks' => 'Transfer request awaiting approval',
    ]);

    MaterialTransferItem::query()->create([
        'material_transfer_id' => $transfer->id,
        'material_id' => $material->id,
        'quantity_requested' => '5.000',
        'quantity_approved' => '0.000',
        'quantity_dispatched' => '0.000',
        'quantity_received' => '0.000',
        'quantity_damaged' => '0.000',
        'quantity_missing' => '0.000',
        'remarks' => 'Need for destination stock',
    ]);

    return $transfer->fresh(['items']);
}

function attachInventoryApprovalStep(MaterialTransfer $transfer, User $requester): ApprovalRequest
{
    $inventoryRole = Role::query()->firstOrCreate([
        'name' => ConstructionRole::InventoryManager->value,
        'guard_name' => 'web',
    ]);

    $workflow = ApprovalWorkflow::query()->create([
        'name' => 'Material Transfer Workflow '.Str::upper(Str::random(4)),
        'code' => 'MTR-WF-'.Str::upper(Str::random(6)),
        'applies_to_type' => MaterialTransfer::class,
        'is_active' => true,
        'allow_self_approval' => false,
    ]);

    $workflowStep = ApprovalWorkflowStep::query()->create([
        'workflow_id' => $workflow->id,
        'step_order' => 1,
        'step_name' => 'Inventory Approval',
        'approver_type' => ApprovalStepApproverType::Role->value,
        'role_id' => $inventoryRole->id,
        'can_reject' => true,
        'can_return' => false,
        'is_mandatory' => true,
    ]);

    $approvalRequest = ApprovalRequest::query()->create([
        'workflow_id' => $workflow->id,
        'request_number' => 'APR-'.Str::upper(Str::random(8)),
        'approvable_type' => MaterialTransfer::class,
        'approvable_id' => $transfer->id,
        'site_id' => $transfer->source_site_id,
        'title' => 'Approval for '.$transfer->transfer_number,
        'summary' => 'Awaiting inventory approval',
        'payload' => [],
        'current_step_order' => 1,
        'status' => ApprovalRequestStatus::Submitted->value,
        'created_by' => $requester->id,
        'submitted_by' => $requester->id,
        'submitted_at' => now(),
    ]);

    $requestStep = ApprovalRequestStep::query()->create([
        'approval_request_id' => $approvalRequest->id,
        'workflow_step_id' => $workflowStep->id,
        'step_order' => 1,
        'step_name' => $workflowStep->step_name,
        'approver_type' => ApprovalStepApproverType::Role->value,
        'role_id' => $inventoryRole->id,
        'can_reject' => true,
        'can_return' => false,
        'is_mandatory' => true,
        'status' => ApprovalRequestStepStatus::Current->value,
        'started_at' => now(),
    ]);

    $approvalRequest->update([
        'current_request_step_id' => $requestStep->id,
    ]);

    return $approvalRequest->fresh(['currentStep']);
}

function makeApprovedTransfer(
    User $requester,
    User $approver,
    Site $sourceSite,
    SiteStore $sourceStore,
    Site $destinationSite,
    SiteStore $destinationStore,
    Material $material
): MaterialTransfer {
    $transfer = MaterialTransfer::query()->create([
        'transfer_number' => 'MTR-'.Str::upper(Str::random(8)),
        'source_site_id' => $sourceSite->id,
        'source_store_id' => $sourceStore->id,
        'destination_site_id' => $destinationSite->id,
        'destination_store_id' => $destinationStore->id,
        'requested_by' => $requester->id,
        'approved_by' => $approver->id,
        'approved_at' => now(),
        'submitted_at' => now()->subMinute(),
        'status' => MaterialTransferStatus::Approved->value,
        'remarks' => 'Approved transfer ready for dispatch',
    ]);

    MaterialTransferItem::query()->create([
        'material_transfer_id' => $transfer->id,
        'material_id' => $material->id,
        'quantity_requested' => '5.000',
        'quantity_approved' => '5.000',
        'quantity_dispatched' => '0.000',
        'quantity_received' => '0.000',
        'quantity_damaged' => '0.000',
        'quantity_missing' => '0.000',
        'remarks' => 'Approved in full',
    ]);

    return $transfer->fresh(['items']);
}
