<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function srcUrl(): Attribute
    {
        $image = asset('default/default.jpg');

        if (Storage::disk('public')->exists($this->src)) {
            $image = asset('storage/' . ltrim((string) $this->src, '/'));
        }

        return Attribute::make(
            get: fn () => $image,
        );
    }
}