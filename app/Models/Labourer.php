<?php

namespace App\Models;

use App\Enums\LabourSkillType;
use App\Enums\RecordStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Labourer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'labour_code',
        'name',
        'id_no',
        'kra_pin',
        'profession',
        'skill_type',
        'phone',
        'daily_rate',
        'assigned_site_id',
        'status',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'skill_type' => LabourSkillType::class,
            'daily_rate' => 'decimal:2',
            'status' => RecordStatus::class,
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class, 'assigned_site_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
