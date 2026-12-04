<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class GeneralSetting extends Model
{
    use HasFactory;


    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'logo_id' => 'integer',
            'favicon_id' => 'integer',
            'footer_logo_id' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function logoMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'logo_id');
    }

    public function faviconMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'favicon_id');
    }

    public function footerLogoMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'footer_logo_id');
    }

    public function hasConfiguredData(): Attribute
    {
        return Attribute::make(
            get: fn () => filled($this->website_name)
                || filled($this->phone)
                || filled($this->whatsapp)
                || filled($this->email)
                || filled($this->address)
                || filled($this->logo_id)
                || filled($this->favicon_id)
                || filled($this->footer_logo_id)
        );
    }

    public function logo(): Attribute
    {
        return $this->mediaUrlAttribute('logoMedia');
    }

    public function favicon(): Attribute
    {
        return Attribute::make(
            get: function () {
                $media = $this->faviconMedia;

                if ($media?->src && Storage::disk('public')->exists($media->src)) {
                    return asset('storage/' . ltrim((string) $media->src, '/'));
                }

                return asset('favicon.png');
            }
        );
    }

    public function footerLogo(): Attribute
    {
        return $this->mediaUrlAttribute('footerLogoMedia');
    }

    private function mediaUrlAttribute(string $relation): Attribute
    {
        return Attribute::make(
            get: function () use ($relation) {
                $media = $this->{$relation};

                if ($media?->src && Storage::disk('public')->exists($media->src)) {
                    return asset('storage/' . ltrim((string) $media->src, '/'));
                }

                return asset('admin/assets/img/logo/conslogo.png');
            }
        );
    }
}
