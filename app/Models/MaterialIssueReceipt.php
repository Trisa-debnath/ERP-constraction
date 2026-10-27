<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class MaterialIssueReceipt extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_issue_request_id',
        'receipt_number',
        'issue_date',
        'receiver_name',
        'receiver_employee_id',
        'issued_by',
        'confirmed_by',
        'receiver_signature_attachment_id',
        'remarks',
        'printed_at',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'printed_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(MaterialIssueRequest::class, 'material_issue_request_id');
    }

    public function receiverEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'receiver_employee_id');
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function confirmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    public function signatureAttachment(): BelongsTo
    {
        return $this->belongsTo(Attachment::class, 'receiver_signature_attachment_id');
    }

    public function printableDocuments(): MorphMany
    {
        return $this->morphMany(PrintableDocument::class, 'printable')->latest('generated_at');
    }
}
