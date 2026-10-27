<?php

namespace App\Models;

use App\Enums\EquipmentMaintenanceStatus;
use App\Modules\Common\Attachments\Concerns\HasAttachments;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class EquipmentMaintenanceRecord extends Model
{
    use HasAttachments, HasFactory, SoftDeletes;

    protected $fillable = [
        'maintenance_number',
        'maintenance_plan_id',
        'equipment_id',
        'site_id',
        'maintenance_type',
        'service_date',
        'next_service_date',
        'current_mileage',
        'current_hour_meter',
        'service_interval_days',
        'service_interval_mileage',
        'service_interval_hours',
        'next_service_mileage',
        'next_service_hour_meter',
        'maintenance_description',
        'maintenance_cost',
        'technician_vendor_name',
        'supplier_id',
        'approved_by',
        'approved_at',
        'status',
        'repair_status',
        'started_at',
        'completed_at',
        'remarks',
        'metadata',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'service_date' => 'date',
            'next_service_date' => 'date',
            'current_mileage' => 'decimal:2',
            'current_hour_meter' => 'decimal:2',
            'service_interval_mileage' => 'decimal:2',
            'service_interval_hours' => 'decimal:2',
            'next_service_mileage' => 'decimal:2',
            'next_service_hour_meter' => 'decimal:2',
            'maintenance_cost' => 'decimal:2',
            'approved_at' => 'datetime',
            'status' => EquipmentMaintenanceStatus::class,
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'metadata' => 'array',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(EquipmentMaintenancePlan::class, 'maintenance_plan_id');
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function costItems(): HasMany
    {
        return $this->hasMany(EquipmentMaintenanceCostItem::class, 'maintenance_record_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(EquipmentMaintenanceHistory::class, 'maintenance_record_id')->latest('happened_at');
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(EquipmentServiceReminder::class, 'maintenance_record_id');
    }

    public function approvalRequests(): MorphMany
    {
        return $this->morphMany(ApprovalRequest::class, 'approvable')->latest('id');
    }

    public function printableDocuments(): MorphMany
    {
        return $this->morphMany(PrintableDocument::class, 'printable')->latest('generated_at');
    }

    public function digitalSignatures(): MorphMany
    {
        return $this->morphMany(DigitalSignature::class, 'signable')->latest('signed_at');
    }
}
