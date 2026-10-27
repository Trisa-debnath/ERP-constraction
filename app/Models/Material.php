<?php

namespace App\Models;

use App\Enums\RecordStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Material extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'material_code',
        'material_name',
        'category_id',
        'unit_id',
        'default_reorder_level',
        'maximum_stock_level',
        'purchase_cost',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'default_reorder_level' => 'decimal:3',
            'maximum_stock_level' => 'decimal:3',
            'purchase_cost' => 'decimal:4',
            'status' => RecordStatus::class,
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(MaterialCategory::class, 'category_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(UnitOfMeasure::class, 'unit_id');
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(SiteMaterialStock::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', RecordStatus::Active);
    }
}
