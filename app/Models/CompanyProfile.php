<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CompanyProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'registration_number',
        'tax_number',
        'phone_code',
        'phone',
        'email',
        'website',
        'address',
        'logo_path',
        'timezone',
        'currency_code',
        'date_format',
        'document_footer',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function logoUrl(): ?string
    {
        if (! $this->logo_path) {
            return null;
        }

        $disk = config('filesystems.default', 'public');

        if (! Storage::disk($disk)->exists($this->logo_path)) {
            return null;
        }

        return Storage::disk($disk)->url($this->logo_path);
    }
}
