<?php

namespace App\Models;

use App\Enums\ApprovalDecision;
use App\Enums\MaterialIssueStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaterialIssueRequest extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'issue_request_number',
        'site_id',
        'store_id',
        'requested_by',
        'requested_for_employee_id',
        'receiver_name',
        'purpose_of_use',
        'site_manager_approval_status',
        'site_manager_approved_by',
        'site_manager_approved_at',
        'site_manager_remarks',
        'office_admin_confirmation_status',
        'office_admin_confirmed_by',
        'office_admin_confirmed_at',
        'office_admin_remarks',
        'confirmation_receipt_number',
        'issue_date',
        'status',
        'submitted_at',
        'issued_by',
        'issued_at',
        'closed_at',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'site_manager_approval_status' => ApprovalDecision::class,
            'site_manager_approved_at' => 'datetime',
            'office_admin_confirmation_status' => ApprovalDecision::class,
            'office_admin_confirmed_at' => 'datetime',
            'issue_date' => 'date',
            'status' => MaterialIssueStatus::class,
            'submitted_at' => 'datetime',
            'issued_at' => 'datetime',
            'closed_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(SiteStore::class, 'store_id');
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function requestedForEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'requested_for_employee_id');
    }

    public function siteManagerApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'site_manager_approved_by');
    }

    public function officeAdminConfirmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'office_admin_confirmed_by');
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(MaterialIssueItem::class)->orderBy('id');
    }

    public function receipt(): HasOne
    {
        return $this->hasOne(MaterialIssueReceipt::class)->latestOfMany();
    }

    public function returns(): HasMany
    {
        return $this->hasMany(MaterialIssueReturn::class)->latest('return_date');
    }

    public function approvalRequests(): MorphMany
    {
        return $this->morphMany(ApprovalRequest::class, 'approvable')->latest('id');
    }

    public function printableDocuments(): MorphMany
    {
        return $this->morphMany(PrintableDocument::class, 'printable')->latest('generated_at');
    }

    public function digitalSignatures(): MorphMany
    {
        return $this->morphMany(DigitalSignature::class, 'signable')->latest('signed_at');
    }
}
