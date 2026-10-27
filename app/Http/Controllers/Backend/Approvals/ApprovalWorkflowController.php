<?php

namespace App\Http\Controllers\Backend\Approvals;

use App\DataTables\ApprovalWorkflowDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Approvals\ApprovalWorkflowRequest;
use App\Models\ApprovalWorkflow;
use App\Models\EquipmentMaintenanceRecord;
use App\Models\EquipmentMovement;
use App\Models\MaterialIssueRequest;
use App\Models\MaterialTransfer;
use App\Models\Permission;
use App\Models\ProgressReport;
use App\Models\PurchaseReorderRequest;
use App\Models\Role;
use App\Models\User;
use App\Modules\Approvals\Services\ApprovalWorkflowService;

class ApprovalWorkflowController extends Controller
{
    public function __construct(private readonly ApprovalWorkflowService $approvalWorkflowService) {}

    public function index(ApprovalWorkflowDataTable $dataTable)
    {
        return $dataTable->render('admin.approvals.workflows.index');
    }

    public function create()
    {
        abort(403);
        return view('admin.approvals.workflows.create', $this->formData(new ApprovalWorkflow([
            'is_active' => true,
            'allow_self_approval' => false,
        ])));
    }

    public function store(ApprovalWorkflowRequest $request)
    {
        $workflow = $this->approvalWorkflowService->create($request->validated());

        activity()->causedBy($request->user())->performedOn($workflow)->event('created')->log('Created approval workflow');

        return to_route('admin.approvals.workflows.index')->withSuccess(__('Approval workflow created successfully.'));
    }

    public function edit(ApprovalWorkflow $workflow)
    {
        return view('admin.approvals.workflows.edit', $this->formData($workflow->loadMissing(['steps.role', 'steps.user', 'steps.requiredPermission'])));
    }

    public function update(ApprovalWorkflowRequest $request, ApprovalWorkflow $workflow)
    {
        $workflow = $this->approvalWorkflowService->update($workflow, $request->validated());

        activity()->causedBy($request->user())->performedOn($workflow)->event('updated')->log('Updated approval workflow');

        return to_route('admin.approvals.workflows.index')->withSuccess(__('Approval workflow updated successfully.'));
    }

    private function formData(ApprovalWorkflow $workflow): array
    {
        return [
            'workflow' => $workflow,
            'roles' => Role::query()->orderBy('name')->pluck('name', 'id')->all(),
            'users' => User::query()->orderBy('name')->pluck('name', 'id')->all(),
            'permissions' => Permission::query()->orderBy('name')->pluck('name', 'id')->all(),
            'appliesToTypes' => [
                MaterialTransfer::class => __('Material Transfer'),
                MaterialIssueRequest::class => __('Material Issue Request'),
                PurchaseReorderRequest::class => __('Purchase Reorder Request'),
                ProgressReport::class => __('Progress Report'),
                EquipmentMovement::class => __('Equipment Movement'),
                EquipmentMaintenanceRecord::class => __('Equipment Maintenance Record'),
            ],
        ];
    }
}
