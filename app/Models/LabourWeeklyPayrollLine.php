<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LabourWeeklyPayrollLine extends Model
{
    use HasFactory;

    protected $fillable = [
        'payroll_id',
        'labour_id',
        'days_present',
        'daily_rate',
        'gross_wage',
    ];

    protected function casts(): array
    {
        return [
            'days_present' => 'decimal:2',
            'daily_rate' => 'decimal:2',
            'gross_wage' => 'decimal:2',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function payroll(): BelongsTo
    {
        return $this->belongsTo(LabourWeeklyPayroll::class, 'payroll_id');
    }

    public function labourer(): BelongsTo
    {
        return $this->belongsTo(Labourer::class, 'labour_id');
    }
}
