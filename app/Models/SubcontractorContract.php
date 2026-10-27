<?php

namespace App\Models;

use App\Enums\SubcontractorContractStatus;
use App\Modules\Common\Attachments\Concerns\HasAttachments;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubcontractorContract extends Model
{
    use HasAttachments, HasFactory, SoftDeletes;

    protected $fillable = [
        'contract_number',
        'subcontractor_id',
        'site_id',
        'title',
        'scope_description',
        'contract_value',
        'retention_percent',
        'withholding_percent',
        'advance_amount',
        'start_date',
        'end_date',
        'retention_release_date',
        'status',
        'remarks',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'contract_value' => 'decimal:2',
            'retention_percent' => 'decimal:2',
            'withholding_percent' => 'decimal:2',
            'advance_amount' => 'decimal:2',
            'start_date' => 'date',
            'end_date' => 'date',
            'retention_release_date' => 'date',
            'status' => SubcontractorContractStatus::class,
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function subcontractor(): BelongsTo
    {
        return $this->belongsTo(Subcontractor::class);
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function paymentCertificates(): HasMany
    {
        return $this->hasMany(SubcontractorPaymentCertificate::class, 'contract_id')->latest('id');
    }

    public function advances(): HasMany
    {
        return $this->hasMany(SubcontractorAdvance::class, 'contract_id')->latest('id');
    }

    public function retentionLedger(): HasMany
    {
        return $this->hasMany(SubcontractorRetentionLedger::class, 'contract_id')->latest('id');
    }
}
