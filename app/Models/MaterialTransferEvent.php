<?php

namespace App\Models;

use App\Enums\MaterialTransferStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialTransferEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_transfer_id',
        'event_type',
        'action_token',
        'from_status',
        'to_status',
        'action_by',
        'action_at',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'from_status' => MaterialTransferStatus::class,
            'to_status' => MaterialTransferStatus::class,
            'action_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function transfer(): BelongsTo
    {
        return $this->belongsTo(MaterialTransfer::class, 'material_transfer_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'action_by');
    }
}
