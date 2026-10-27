<?php

namespace App\Models;

use Brick\Math\BigDecimal;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaterialIssueItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_issue_request_id',
        'material_id',
        'quantity_requested',
        'quantity_approved',
        'quantity_confirmed',
        'quantity_issued',
        'quantity_returned_total',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'quantity_requested' => 'decimal:3',
            'quantity_approved' => 'decimal:3',
            'quantity_confirmed' => 'decimal:3',
            'quantity_issued' => 'decimal:3',
            'quantity_returned_total' => 'decimal:3',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(MaterialIssueRequest::class, 'material_issue_request_id');
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function returnItems(): HasMany
    {
        return $this->hasMany(MaterialIssueReturnItem::class);
    }

    public function remainingConfirmedToIssue(): string
    {
        return (string) BigDecimal::of((string) $this->quantity_confirmed)
            ->minus($this->quantity_issued)
            ->toScale(3);
    }

    public function availableToReturn(): string
    {
        return (string) BigDecimal::of((string) $this->quantity_issued)
            ->minus($this->quantity_returned_total)
            ->toScale(3);
    }

    public function netIssued(): string
    {
        return (string) BigDecimal::of((string) $this->quantity_issued)
            ->minus($this->quantity_returned_total)
            ->toScale(3);
    }
}
