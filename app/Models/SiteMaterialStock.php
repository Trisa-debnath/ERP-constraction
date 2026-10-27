<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SiteMaterialStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_id',
        'store_id',
        'material_id',
        'quantity_on_hand',
        'quantity_reserved',
        'reorder_level',
        'maximum_stock_level',
        'average_cost',
        'last_transaction_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity_on_hand' => 'decimal:3',
            'quantity_reserved' => 'decimal:3',
            'reorder_level' => 'decimal:3',
            'maximum_stock_level' => 'decimal:3',
            'average_cost' => 'decimal:4',
            'last_transaction_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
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

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(InventoryTransaction::class, 'material_id', 'material_id')
            ->whereColumn('inventory_transactions.store_id', 'site_material_stocks.store_id');
    }
}
