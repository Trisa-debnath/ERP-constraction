<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialIssueReturnItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_issue_return_id',
        'material_issue_item_id',
        'material_id',
        'quantity_returned',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'quantity_returned' => 'decimal:3',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function returnRecord(): BelongsTo
    {
        return $this->belongsTo(MaterialIssueReturn::class, 'material_issue_return_id');
    }

    public function issueItem(): BelongsTo
    {
        return $this->belongsTo(MaterialIssueItem::class, 'material_issue_item_id');
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }
}
