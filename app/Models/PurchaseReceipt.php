<?php

namespace App\Models;

use App\Modules\Common\Attachments\Concerns\HasAttachments;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class PurchaseReceipt extends Model
{
    use HasAttachments, HasFactory;

    protected $fillable = [
        'receipt_number',
        'site_id',
        'store_id',
        'supplier_id',
        'purchase_request_id',
        'supplier_reference',
        'supplier_invoice_number',
        'idempotency_key',
        'received_date',
        'received_by',
        'approved_by',
        'approved_at',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'received_date' => 'date',
            'approved_at' => 'datetime',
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

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function purchaseRequest(): BelongsTo
    {
        return $this->belongsTo(PurchaseReorderRequest::class, 'purchase_request_id');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseReceiptItem::class)->orderBy('id');
    }

    public function returns(): HasMany
    {
        return $this->hasMany(PurchaseReturn::class, 'purchase_receipt_id')->latest('id');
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
