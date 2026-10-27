<?php

namespace App\Models;

use App\Enums\OccupancyStatus;
use App\Enums\OccupantType;
use App\Enums\RecordStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Occupant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'occupant_code',
        'occupant_name',
        'identity_number',
        'email',
        'contact_number',
        'type',
        'company_name',
        'address',
        'emergency_contact_name',
        'emergency_contact_number',
        'linked_employee_id',
        'linked_supplier_id',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $appends = [
        'occupancy_state',
    ];

    protected function casts(): array
    {
        return [
            'type' => OccupantType::class,
            'status' => RecordStatus::class,
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function linkedEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'linked_employee_id');
    }

    public function linkedSupplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'linked_supplier_id');
    }

    public function activeAllocation(): HasOne
    {
        return $this->hasOne(OccupancyAllocation::class)
            ->where('status', OccupancyStatus::Active)
            ->latestOfMany('allocated_from');
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(OccupancyAllocation::class)->orderByDesc('allocated_from');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getOccupancyStateAttribute(): string
    {
        if ($this->relationLoaded('activeAllocation') && $this->activeAllocation !== null) {
            return 'active';
        }

        if (! $this->relationLoaded('allocations')) {
            if ($this->activeAllocation()->exists()) {
                return 'active';
            }

            return $this->allocations()->exists() ? 'former' : 'unallocated';
        }

        return $this->allocations->isEmpty() ? 'unallocated' : 'former';
    }

    public function occupancyStateLabel(): string
    {
        return match ($this->occupancy_state) {
            'active' => 'Active',
            'former' => 'Former',
            default => 'Unallocated',
        };
    }
}
