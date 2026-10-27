<?php

namespace App\Models;

use App\Enums\MaterialTransferStatus;
use App\Modules\Common\Attachments\Concerns\HasAttachments;
use Brick\Math\BigDecimal;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaterialTransfer extends Model
{
    use HasAttachments, HasFactory, SoftDeletes;

    protected $fillable = [
        'transfer_number',
        'source_site_id',
        'source_store_id',
        'destination_site_id',
        'destination_store_id',
        'requested_by',
        'approved_by',
        'approved_at',
        'rejected_by',
        'rejected_at',
        'transfer_date',
        'dispatched_by',
        'dispatched_at',
        'received_by',
        'received_at',
        'completed_by',
        'completed_at',
        'status',
        'remarks',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
            'transfer_date' => 'date',
            'dispatched_at' => 'datetime',
            'received_at' => 'datetime',
            'completed_at' => 'datetime',
            'submitted_at' => 'datetime',
            'status' => MaterialTransferStatus::class,
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function sourceSite(): BelongsTo
    {
        return $this->belongsTo(Site::class, 'source_site_id');
    }

    public function sourceStore(): BelongsTo
    {
        return $this->belongsTo(SiteStore::class, 'source_store_id');
    }

    public function destinationSite(): BelongsTo
    {
        return $this->belongsTo(Site::class, 'destination_site_id');
    }

    public function destinationStore(): BelongsTo
    {
        return $this->belongsTo(SiteStore::class, 'destination_store_id');
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function dispatcher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dispatched_by');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function completer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(MaterialTransferItem::class)->orderBy('id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(MaterialTransferEvent::class)->latest('action_at');
    }

    public function approvalRequests(): MorphMany
    {
        return $this->morphMany(ApprovalRequest::class, 'approvable')->latest('id');
    }

    public function hasAnyDispatch(): bool
    {
        return $this->items->contains(fn (MaterialTransferItem $item) => BigDecimal::of((string) $item->quantity_dispatched)->isGreaterThan(BigDecimal::zero()));
    }

    public function hasOutstandingTransit(): bool
    {
        return $this->items->contains(fn (MaterialTransferItem $item) => BigDecimal::of($item->remainingDispatchedToAccount())->isGreaterThan(BigDecimal::zero()));
    }
}
