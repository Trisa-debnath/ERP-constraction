<?php

namespace App\Modules\Notifications\Services;

use App\Enums\NotificationChannel;
use App\Enums\NotificationDeliveryStatus;
use App\Enums\NotificationPriority;
use App\Enums\NotificationType;
use App\Jobs\DeliverNotificationJob;
use App\Jobs\DeliverPushNotificationJob;
use App\Models\NotificationDelivery;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Support\Collection;

class NotificationPublisher
{
    public function __construct(
        private readonly NotificationPreferenceService $notificationPreferenceService,
    ) {}

    public function publish(
        NotificationType $type,
        iterable $recipients,
        string $title,
        string $message,
        array $data = [],
        ?int $siteId = null,
        NotificationPriority $priority = NotificationPriority::Normal,
        ?string $dedupeKey = null,
        int $suppressForMinutes = 30,
    ): Collection {
        $notifications = collect();

        foreach (collect($recipients)->filter() as $recipient) {
            if (! $recipient instanceof User) {
                continue;
            }

            $channels = $this->notificationPreferenceService->enabledChannelsFor($recipient, $type, $siteId);

            if (! collect($channels)->contains(true)) {
                continue;
            }

            if ($this->duplicateExists($recipient, $type, $siteId, $dedupeKey, $suppressForMinutes)) {
                continue;
            }

            $notification = UserNotification::query()->create([
                'user_id' => $recipient->id,
                'site_id' => $siteId,
                'type' => $type->value,
                'title' => $title,
                'message' => $message,
                'data' => $data,
                'priority' => $priority->value,
                'dedupe_key' => $dedupeKey,
                'created_at' => now(),
            ]);

            if (($channels[NotificationChannel::InApp->value] ?? false) === true) {
                NotificationDelivery::query()->create([
                    'notification_id' => $notification->id,
                    'channel' => NotificationChannel::InApp->value,
                    'recipient' => 'user:'.$recipient->id,
                    'status' => NotificationDeliveryStatus::Delivered->value,
                    'attempted_at' => now(),
                    'delivered_at' => now(),
                ]);
            }

            if (($channels[NotificationChannel::Email->value] ?? false) === true) {
                $delivery = NotificationDelivery::query()->create([
                    'notification_id' => $notification->id,
                    'channel' => NotificationChannel::Email->value,
                    'recipient' => $recipient->email,
                    'status' => NotificationDeliveryStatus::Queued->value,
                ]);

                DeliverNotificationJob::dispatch($delivery->id);
            }

            if (($channels[NotificationChannel::Push->value] ?? false) === true) {
                $delivery = NotificationDelivery::query()->create([
                    'notification_id' => $notification->id,
                    'channel' => NotificationChannel::Push->value,
                    'recipient' => 'user:'.$recipient->id,
                    'status' => NotificationDeliveryStatus::Queued->value,
                ]);

                DeliverPushNotificationJob::dispatch($delivery->id);
            }

            $notifications->push($notification->load('deliveries'));
        }

        return $notifications;
    }

    private function duplicateExists(
        User $recipient,
        NotificationType $type,
        ?int $siteId,
        ?string $dedupeKey,
        int $suppressForMinutes,
    ): bool {
        if (blank($dedupeKey)) {
            return false;
        }

        return UserNotification::query()
            ->where('user_id', $recipient->id)
            ->where('type', $type->value)
            ->where('dedupe_key', $dedupeKey)
            ->where('site_id', $siteId)
            ->where('created_at', '>=', now()->subMinutes($suppressForMinutes))
            ->exists();
    }
}
