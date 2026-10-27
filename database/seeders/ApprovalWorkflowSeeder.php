<?php

namespace Database\Seeders;

use App\Enums\ApprovalStepApproverType;
use App\Enums\ConstructionRole;
use App\Models\ApprovalWorkflow;
use App\Models\EquipmentMaintenanceRecord;
use App\Models\EquipmentMovement;
use App\Models\MaterialIssueRequest;
use App\Models\MaterialTransfer;
use App\Models\ProgressReport;
use App\Models\PurchaseReorderRequest;
use App\Models\Role;
use Illuminate\Database\Seeder;

class ApprovalWorkflowSeeder extends Seeder
{
    public function run(): void
    {
        $roleIds = Role::query()
            ->whereIn('name', [
                ConstructionRole::SiteManager->value,
                ConstructionRole::SiteOfficeAdmin->value,
            ])
            ->pluck('id', 'name');

        $workflowBlueprints = [
            [
                'code' => 'MAT-TRANSFER-APR',
                'name' => 'Material Transfer Approval',
                'applies_to_type' => MaterialTransfer::class,
                'description' => 'Two-step approval workflow for material transfers.',
            ],
            [
                'code' => 'MAT-ISSUE-REQ-APR',
                'name' => 'Material Issue Request Approval',
                'applies_to_type' => MaterialIssueRequest::class,
                'description' => 'Two-step approval workflow for material issue requests.',
            ],
            [
                'code' => 'PUR-REORDER-APR',
                'name' => 'Purchase Reorder Request Approval',
                'applies_to_type' => PurchaseReorderRequest::class,
                'description' => 'Two-step approval workflow for purchase reorder requests.',
            ],
            [
                'code' => 'PROGRESS-REPORT-APR',
                'name' => 'Progress Report Approval',
                'applies_to_type' => ProgressReport::class,
                'description' => 'Two-step approval workflow for progress reports.',
            ],
            [
                'code' => 'EQUIP-MOVE-APR',
                'name' => 'Equipment Movement Approval',
                'applies_to_type' => EquipmentMovement::class,
                'description' => 'Two-step approval workflow for equipment movements.',
            ],
            [
                'code' => 'EQUIP-MAINT-APR',
                'name' => 'Equipment Maintenance Record Approval',
                'applies_to_type' => EquipmentMaintenanceRecord::class,
                'description' => 'Two-step approval workflow for equipment maintenance records.',
            ],
        ];

        foreach ($workflowBlueprints as $workflowData) {
            $workflow = ApprovalWorkflow::query()->updateOrCreate(
                ['code' => $workflowData['code']],
                [
                    'name' => $workflowData['name'],
                    'applies_to_type' => $workflowData['applies_to_type'],
                    'description' => $workflowData['description'],
                    'is_active' => true,
                    'allow_self_approval' => false,
                ]
            );

            $steps = [
                [
                    'step_order' => 1,
                    'step_name' => 'Site Manager Approval',
                    'approver_type' => ApprovalStepApproverType::Role->value,
                    'role_id' => $roleIds[ConstructionRole::SiteManager->value] ?? null,
                ],
                [
                    'step_order' => 2,
                    'step_name' => 'Site Office Admin Approval',
                    'approver_type' => ApprovalStepApproverType::Role->value,
                    'role_id' => $roleIds[ConstructionRole::SiteOfficeAdmin->value] ?? null,
                ],
            ];

            foreach ($steps as $stepData) {
                $workflow->steps()->updateOrCreate(
                    ['workflow_id' => $workflow->id, 'step_order' => $stepData['step_order']],
                    [
                        'step_name' => $stepData['step_name'],
                        'approver_type' => $stepData['approver_type'],
                        'role_id' => $stepData['role_id'],
                        'user_id' => null,
                        'required_permission_id' => null,
                        'is_mandatory' => true,
                        'can_reject' => true,
                        'can_return' => false,
                    ]
                );
            }

            $workflow->steps()
                ->whereNotIn('step_order', collect($steps)->pluck('step_order'))
                ->delete();
        }
    }
}
