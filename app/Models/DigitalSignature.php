<?php

namespace App\Models;

use App\Enums\DigitalSignatureMode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class DigitalSignature extends Model
{
    use HasFactory;

    protected $fillable = [
        'signable_type',
        'signable_id',
        'signature_role',
        'signature_mode',
        'signed_by',
        'signer_name',
        'typed_acknowledgement',
        'signature_attachment_id',
        'signature_hash',
        'metadata',
        'signed_at',
        'ip_address',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'signature_mode' => DigitalSignatureMode::class,
            'metadata' => 'array',
            'signed_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function signable(): MorphTo
    {
        return $this->morphTo();
    }

    public function signer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'signed_by');
    }

    public function signatureAttachment(): BelongsTo
    {
        return $this->belongsTo(Attachment::class, 'signature_attachment_id');
    }
}
