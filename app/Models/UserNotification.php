<?php

namespace App\Models;

use App\Enums\NotificationChannel;
use App\Enums\NotificationDeliveryStatus;
use App\Enums\NotificationPriority;
use App\Enums\NotificationType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserNotification extends Model
{
    use HasFactory;

    protected $table = 'notifications';

    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'site_id',
        'type',
        'title',
        'message',
        'data',
        'priority',
        'dedupe_key',
        'read_at',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => NotificationType::class,
            'data' => 'array',
            'priority' => NotificationPriority::class,
            'read_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(NotificationDelivery::class, 'notification_id');
    }

    public function markAsRead(): void
    {
        if ($this->read_at) {
            return;
        }

        $this->forceFill(['read_at' => now()])->save();
        $this->deliveries()
            ->where('channel', NotificationChannel::InApp->value)
            ->update(['status' => NotificationDeliveryStatus::Read->value]);
    }

    public function markAsUnread(): void
    {
        if (! $this->read_at) {
            return;
        }

        $this->forceFill(['read_at' => null])->save();
        $this->deliveries()
            ->where('channel', NotificationChannel::InApp->value)
            ->update(['status' => NotificationDeliveryStatus::Delivered->value]);
    }
}
