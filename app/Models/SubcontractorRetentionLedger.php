<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubcontractorRetentionLedger extends Model
{
    use HasFactory;

    protected $table = 'subcontractor_retention_ledger';

    protected $fillable = [
        'contract_id',
        'certificate_id',
        'amount',
        'type',
        'status',
        'release_due_date',
        'released_at',
        'remarks',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'release_due_date' => 'date',
            'released_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(SubcontractorContract::class, 'contract_id');
    }

    public function certificate(): BelongsTo
    {
        return $this->belongsTo(SubcontractorPaymentCertificate::class, 'certificate_id');
    }
}
