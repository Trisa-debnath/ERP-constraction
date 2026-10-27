<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseReceiptItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_receipt_id',
        'purchase_reorder_item_id',
        'material_id',
        'accepted_quantity',
        'rejected_quantity',
        'damaged_quantity',
        'actual_unit_cost',
        'total_cost',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'accepted_quantity' => 'decimal:3',
            'rejected_quantity' => 'decimal:3',
            'damaged_quantity' => 'decimal:3',
            'actual_unit_cost' => 'decimal:4',
            'total_cost' => 'decimal:4',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function receipt(): BelongsTo
    {
        return $this->belongsTo(PurchaseReceipt::class, 'purchase_receipt_id');
    }

    public function reorderItem(): BelongsTo
    {
        return $this->belongsTo(PurchaseReorderItem::class, 'purchase_reorder_item_id');
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }
}
