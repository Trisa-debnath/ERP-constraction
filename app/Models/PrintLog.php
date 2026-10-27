<?php

namespace App\Models;

use App\Enums\PrintableDocumentLogAction;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrintLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'printable_document_id',
        'action_type',
        'logged_by',
        'logged_at',
        'copies',
        'ip_address',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'action_type' => PrintableDocumentLogAction::class,
            'logged_at' => 'datetime',
        ];
    }

    public function printableDocument(): BelongsTo
    {
        return $this->belongsTo(PrintableDocument::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'logged_by');
    }
}
