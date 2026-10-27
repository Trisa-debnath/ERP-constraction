<?php

namespace App\Models;

use Brick\Math\BigDecimal;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PurchaseReorderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_reorder_request_id',
        'material_id',
        'current_stock',
        'reorder_level',
        'requested_quantity',
        'estimated_unit_cost',
        'approved_quantity',
        'accepted_quantity_total',
        'rejected_quantity_total',
        'damaged_quantity_total',
        'supplier_id',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'current_stock' => 'decimal:3',
            'reorder_level' => 'decimal:3',
            'requested_quantity' => 'decimal:3',
            'estimated_unit_cost' => 'decimal:4',
            'approved_quantity' => 'decimal:3',
            'accepted_quantity_total' => 'decimal:3',
            'rejected_quantity_total' => 'decimal:3',
            'damaged_quantity_total' => 'decimal:3',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function purchaseRequest(): BelongsTo
    {
        return $this->belongsTo(PurchaseReorderRequest::class, 'purchase_reorder_request_id');
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function receiptItems(): HasMany
    {
        return $this->hasMany(PurchaseReceiptItem::class);
    }

    public function targetQuantity(): string
    {
        return (string) BigDecimal::of((string) ($this->approved_quantity ?? $this->requested_quantity))->toScale(3);
    }

    public function processedQuantity(): string
    {
        return (string) BigDecimal::of((string) $this->accepted_quantity_total)
            ->plus($this->rejected_quantity_total)
            ->plus($this->damaged_quantity_total)
            ->toScale(3);
    }

    public function remainingQuantity(): string
    {
        return (string) BigDecimal::of($this->targetQuantity())
            ->minus($this->processedQuantity())
            ->toScale(3);
    }
}
