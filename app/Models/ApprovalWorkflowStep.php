<?php

namespace App\Models;

use App\Enums\ApprovalStepApproverType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ApprovalWorkflowStep extends Model
{
    use HasFactory;

    protected $fillable = [
        'workflow_id',
        'step_order',
        'step_name',
        'approver_type',
        'role_id',
        'user_id',
        'required_permission_id',
        'is_mandatory',
        'can_reject',
        'can_return',
    ];

    protected function casts(): array
    {
        return [
            'approver_type' => ApprovalStepApproverType::class,
            'is_mandatory' => 'boolean',
            'can_reject' => 'boolean',
            'can_return' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function workflow(): BelongsTo
    {
        return $this->belongsTo(ApprovalWorkflow::class, 'workflow_id');
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function requiredPermission(): BelongsTo
    {
        return $this->belongsTo(Permission::class, 'required_permission_id');
    }

    public function requestSteps(): HasMany
    {
        return $this->hasMany(ApprovalRequestStep::class, 'workflow_step_id');
    }
}
