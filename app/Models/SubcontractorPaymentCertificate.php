<?php

namespace App\Models;

use App\Enums\PaymentCertificateStatus;
use App\Modules\Common\Attachments\Concerns\HasAttachments;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubcontractorPaymentCertificate extends Model
{
    use HasAttachments, HasFactory, SoftDeletes;

    protected $fillable = [
        'certificate_number',
        'contract_id',
        'subcontractor_id',
        'site_id',
        'period_from',
        'period_to',
        'work_done_percent',
        'previous_percent',
        'gross_work_value',
        'retention_percent',
        'retention_amount',
        'advance_recovery',
        'previous_payments',
        'amount_before_tax',
        'withholding_percent',
        'withholding_amount',
        'vat_percent',
        'vat_amount',
        'net_payable',
        'status',
        'remarks',
        'submitted_at',
        'approved_at',
        'paid_at',
        'approved_by',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'period_from' => 'date',
            'period_to' => 'date',
            'work_done_percent' => 'decimal:2',
            'previous_percent' => 'decimal:2',
            'gross_work_value' => 'decimal:2',
            'retention_percent' => 'decimal:2',
            'retention_amount' => 'decimal:2',
            'advance_recovery' => 'decimal:2',
            'previous_payments' => 'decimal:2',
            'amount_before_tax' => 'decimal:2',
            'withholding_percent' => 'decimal:2',
            'withholding_amount' => 'decimal:2',
            'vat_percent' => 'decimal:2',
            'vat_amount' => 'decimal:2',
            'net_payable' => 'decimal:2',
            'status' => PaymentCertificateStatus::class,
            'submitted_at' => 'datetime',
            'approved_at' => 'datetime',
            'paid_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(SubcontractorContract::class, 'contract_id');
    }

    public function subcontractor(): BelongsTo
    {
        return $this->belongsTo(Subcontractor::class);
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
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
