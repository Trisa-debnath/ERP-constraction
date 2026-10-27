<?php

namespace App\Models;

use App\Enums\ApprovalRequestStepStatus;
use App\Enums\ApprovalStepApproverType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ApprovalRequestStep extends Model
{
    use HasFactory;

    protected $table = 'request_steps';

    protected $fillable = [
        'approval_request_id',
        'workflow_step_id',
        'step_order',
        'step_name',
        'approver_type',
        'role_id',
        'user_id',
        'required_permission_id',
        'can_reject',
        'can_return',
        'is_mandatory',
        'status',
        'acted_by',
        'started_at',
        'acted_at',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'approver_type' => ApprovalStepApproverType::class,
            'status' => ApprovalRequestStepStatus::class,
            'can_reject' => 'boolean',
            'can_return' => 'boolean',
            'is_mandatory' => 'boolean',
            'started_at' => 'datetime',
            'acted_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function approvalRequest(): BelongsTo
    {
        return $this->belongsTo(ApprovalRequest::class, 'approval_request_id');
    }

    public function workflowStep(): BelongsTo
    {
        return $this->belongsTo(ApprovalWorkflowStep::class, 'workflow_step_id');
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // public function requiredPermission(): BelongsTo
    // {
    //     return $this->belongsTo(Permission::class, 'required_permission_id');
    // }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acted_by');
    }

    public function actions(): HasMany
    {
        return $this->hasMany(ApprovalAction::class, 'request_step_id')->orderBy('action_at');
    }
}
