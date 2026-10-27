<?php

namespace App\Models;

use App\Enums\RecordStatus;
use App\Enums\SubcontractorType;
use App\Modules\Common\Attachments\Concerns\HasAttachments;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subcontractor extends Model
{
    use HasAttachments, HasFactory, SoftDeletes;

    protected $fillable = [
        'subcontractor_code',
        'name',
        'type',
        'contact_person',
        'phone',
        'email',
        'address',
        'kra_pin',
        'id_passport_no',
        'is_vat_registered',
        'status',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'type' => SubcontractorType::class,
            'is_vat_registered' => 'boolean',
            'status' => RecordStatus::class,
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(SubcontractorContract::class)->latest('id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
