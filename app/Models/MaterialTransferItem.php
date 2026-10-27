<?php

namespace App\Models;

use Brick\Math\BigDecimal;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialTransferItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_transfer_id',
        'material_id',
        'quantity_requested',
        'quantity_approved',
        'quantity_dispatched',
        'quantity_received',
        'quantity_damaged',
        'quantity_missing',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'quantity_requested' => 'decimal:3',
            'quantity_approved' => 'decimal:3',
            'quantity_dispatched' => 'decimal:3',
            'quantity_received' => 'decimal:3',
            'quantity_damaged' => 'decimal:3',
            'quantity_missing' => 'decimal:3',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function transfer(): BelongsTo
    {
        return $this->belongsTo(MaterialTransfer::class, 'material_transfer_id');
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function remainingApprovedToDispatch(): string
    {
        return (string) BigDecimal::of((string) $this->quantity_approved)
            ->minus($this->quantity_dispatched)
            ->toScale(3);
    }

    public function remainingDispatchedToAccount(): string
    {
        return (string) BigDecimal::of((string) $this->quantity_dispatched)
            ->minus($this->quantity_received)
            ->minus($this->quantity_damaged)
            ->minus($this->quantity_missing)
            ->toScale(3);
    }
}
