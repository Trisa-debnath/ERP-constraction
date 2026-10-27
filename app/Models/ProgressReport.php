<?php

namespace App\Models;

use App\Enums\ProgressReportPeriodType;
use App\Enums\ProgressReportStatus;
use App\Modules\Common\Attachments\Concerns\HasAttachments;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Enums\ConstructionRole;

class ProgressReport extends Model
{
    use HasAttachments, HasFactory, SoftDeletes;

    protected $fillable = [
        'site_id',
        'report_number',
        'report_family_uuid',
        'revision_number',
        'revision_of_id',
        'active_revision_key',
        'period_type',
        'report_date',
        'period_start',
        'period_end',
        'supervisor_user_id',
        'supervisor_employee_id',
        'work_completed',
        'work_in_progress',
        'workforce_count',
        'remarks',
        'issues',
        'summary',
        'progress_percentage',
        'key_achievements',
        'outstanding_issues',
        'next_week_plan',
        'completion_analysis',
        'resource_utilization',
        'milestones',
        'delays',
        'risks',
        'status',
        'submitted_by',
        'submitted_at',
        'reviewed_by',
        'reviewed_at',
        'approved_by',
        'approved_at',
        'returned_by',
        'returned_at',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'period_type' => ProgressReportPeriodType::class,
            'report_date' => 'date',
            'period_start' => 'date',
            'period_end' => 'date',
            'progress_percentage' => 'decimal:2',
            'status' => ProgressReportStatus::class,
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'approved_at' => 'datetime',
            'returned_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function supervisorUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_user_id');
    }

    public function supervisorEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'supervisor_employee_id');
    }

    public function preparedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function returnedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'returned_by');
    }

    public function revisionOf(): BelongsTo
    {
        return $this->belongsTo(self::class, 'revision_of_id');
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(self::class, 'report_family_uuid', 'report_family_uuid')->orderBy('revision_number');
    }

    public function workItems(): HasMany
    {
        return $this->hasMany(ProgressReportWorkItem::class)->orderBy('sort_order');
    }

    public function issueItems(): HasMany
    {
        return $this->hasMany(ProgressReportIssueItem::class)->orderBy('sort_order');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ProgressReportStatusHistory::class)->orderByDesc('acted_at');
    }

    public function approvalRequests(): MorphMany
    {
        return $this->morphMany(ApprovalRequest::class, 'approvable')->latest('id');
    }

    public function canBeEditedBy(User $user): bool
    {
        if (! in_array($this->status, [ProgressReportStatus::Draft, ProgressReportStatus::Returned], true)) {
            return false;
        }

        // if ($user->isSuperAdministrator() || $user->hasRole(ConstructionRole::SiteOfficeAdmin->value)) {
        //     return true;
        // }
        // return $user->hasRole(ConstructionRole::Supervisor->value)
        //     && (int) $this->created_by === (int) $user->id;
        return true;
    }

    public function canBeSubmittedBy(User $user): bool
    {
        return $this->canBeEditedBy($user);
    }

    public function canBeDeletedBy(User $user): bool
    {
        return $this->status === ProgressReportStatus::Draft
            && $this->canBeEditedBy($user);
    }

    public function canBeReviewedBy(User $user): bool
    {
        return $this->status === ProgressReportStatus::Submitted;
            // && ($user->isSuperAdministrator() || $user->hasRole(ConstructionRole::SiteManager->value));
    }

    public function canBeApprovedBy(User $user): bool
    {
        return $this->status === ProgressReportStatus::UnderReview;
            // && ($user->isSuperAdministrator() || $user->hasRole(ConstructionRole::SiteManager->value));
    }

    public function canBeReturnedBy(User $user): bool
    {
        return in_array($this->status, [ProgressReportStatus::Submitted, ProgressReportStatus::UnderReview], true);
            // && ($user->isSuperAdministrator() || $user->hasRole(ConstructionRole::SiteManager->value));
    }

    public function canCreateRevision(User $user): bool
    {
        if ($this->status !== ProgressReportStatus::Approved) {
            return false;
        }

        return $user->isSuperAdministrator();
            // || $user->hasRole(ConstructionRole::SiteOfficeAdmin->value)
            // || ($user->hasRole(ConstructionRole::Supervisor->value) && (int) $this->created_by === (int) $user->id);
    }
}
