<?php

namespace App\Models;

use App\Enums\EquipmentCondition;
use App\Enums\EquipmentMovementStatus;
use App\Enums\EquipmentMovementType;
use App\Enums\EquipmentStatus;
use App\Modules\Common\Attachments\Concerns\HasAttachments;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class EquipmentMovement extends Model
{
    use HasAttachments, HasFactory;

    protected $fillable = [
        'movement_number',
        'equipment_id',
        'movement_type',
        'site_id',
        'source_site_id',
        'source_store_id',
        'destination_site_id',
        'destination_store_id',
        'movement_date',
        'movement_time',
        'mileage_reading',
        'hour_meter_reading',
        'machine_condition',
        'working_status',
        'received_by',
        'dispatched_by',
        'approved_by',
        'approved_at',
        'remarks',
        'status',
        'created_by',
        'updated_by',
        'received_at',
        'receipt_mileage_reading',
        'receipt_hour_meter_reading',
        'receipt_condition',
        'receipt_working_status',
        'receipt_location',
        'discrepancy_notes',
        'discrepancy_data',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'movement_type' => EquipmentMovementType::class,
            'movement_date' => 'date',
            'mileage_reading' => 'decimal:2',
            'hour_meter_reading' => 'decimal:2',
            'machine_condition' => EquipmentCondition::class,
            'working_status' => EquipmentStatus::class,
            'approved_at' => 'datetime',
            'status' => EquipmentMovementStatus::class,
            'received_at' => 'datetime',
            'receipt_mileage_reading' => 'decimal:2',
            'receipt_hour_meter_reading' => 'decimal:2',
            'receipt_condition' => EquipmentCondition::class,
            'receipt_working_status' => EquipmentStatus::class,
            'discrepancy_data' => 'array',
            'metadata' => 'array',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function sourceSite(): BelongsTo
    {
        return $this->belongsTo(Site::class, 'source_site_id');
    }

    public function destinationSite(): BelongsTo
    {
        return $this->belongsTo(Site::class, 'destination_site_id');
    }

    public function sourceStore(): BelongsTo
    {
        return $this->belongsTo(SiteStore::class, 'source_store_id');
    }

    public function destinationStore(): BelongsTo
    {
        return $this->belongsTo(SiteStore::class, 'destination_store_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function dispatcher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dispatched_by');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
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

    public function scenarioLabel(): string
    {
        return match ($this->movement_type) {
            EquipmentMovementType::InitialArrival => 'Initial Arrival',
            EquipmentMovementType::Dispatch => 'Dispatch',
            EquipmentMovementType::Return => 'Return',
            EquipmentMovementType::MaintenanceMove => 'Maintenance Move',
            default => 'Transfer',
        };
    }
}
