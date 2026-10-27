<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaterialIssueReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_issue_request_id',
        'return_number',
        'return_date',
        'returned_by',
        'received_by',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'return_date' => 'date',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(MaterialIssueRequest::class, 'material_issue_request_id');
    }

    public function returner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'returned_by');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(MaterialIssueReturnItem::class)->orderBy('id');
    }
}
