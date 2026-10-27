<?php

namespace App\Models;

use App\Enums\ApprovalActionDecision;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApprovalAction extends Model
{
    use HasFactory;

    public $timestamps = true;

    protected $fillable = [
        'approval_request_id',
        'request_step_id',
        'workflow_step_id',
        'action_by',
        'decision',
        'remarks',
        'metadata',
        'action_at',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'decision' => ApprovalActionDecision::class,
            'metadata' => 'array',
            'action_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function approvalRequest(): BelongsTo
    {
        return $this->belongsTo(ApprovalRequest::class, 'approval_request_id');
    }

    public function requestStep(): BelongsTo
    {
        return $this->belongsTo(ApprovalRequestStep::class, 'request_step_id');
    }

    public function workflowStep(): BelongsTo
    {
        return $this->belongsTo(ApprovalWorkflowStep::class, 'workflow_step_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'action_by');
    }
}
