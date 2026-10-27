<?php

namespace App\Models;

use App\Enums\StockAlertStatus;
use App\Enums\StockAlertType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_id',
        'store_id',
        'material_id',
        'alert_type',
        'quantity_on_hand',
        'threshold_quantity',
        'status',
        'detected_at',
        'acknowledged_by',
        'acknowledged_at',
        'resolved_at',
        'resolution_notes',
    ];

    protected function casts(): array
    {
        return [
            'alert_type' => StockAlertType::class,
            'quantity_on_hand' => 'decimal:3',
            'threshold_quantity' => 'decimal:3',
            'status' => StockAlertStatus::class,
            'detected_at' => 'datetime',
            'acknowledged_at' => 'datetime',
            'resolved_at' => 'datetime',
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

    public function acknowledgedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acknowledged_by');
    }
}
