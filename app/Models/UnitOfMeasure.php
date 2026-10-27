<?php

namespace App\Models;

use App\Enums\RecordStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UnitOfMeasure extends Model
{
    use HasFactory;

    protected $table = 'units_of_measure';

    protected $fillable = [
        'name',
        'symbol',
        'precision_scale',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'precision_scale' => 'integer',
            'status' => RecordStatus::class,
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function materials(): HasMany
    {
        return $this->hasMany(Material::class, 'unit_id');
    }
}
