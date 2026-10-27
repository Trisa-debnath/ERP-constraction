<?php

namespace App\Jobs;

use App\Enums\NotificationChannel;
use App\Enums\NotificationDeliveryStatus;
use App\Models\NotificationDelivery;
use App\Modules\Notifications\Services\WebPushService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class DeliverPushNotificationJob implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly int $notificationDeliveryId) {}

    public function handle(WebPushService $webPushService): void
    {
        $delivery = NotificationDelivery::query()
            ->with(['notification.user', 'notification.site'])
            ->find($this->notificationDeliveryId);

        if (! $delivery || $delivery->channel !== NotificationChannel::Push) {
            return;
        }

        $notification = $delivery->notification;
        $user = $notification?->user;

        if (! $user) {
            $delivery->update([
                'status' => NotificationDeliveryStatus::Failed->value,
                'attempted_at' => now(),
                'failure_reason' => 'Notification has no recipient user.',
            ]);

            return;
        }

        $delivery->update([
            'status' => NotificationDeliveryStatus::Sent->value,
            'attempted_at' => now(),
        ]);

        try {
            $url = data_get($notification->data, 'url') ?? '/dashboard';

            $result = $webPushService->sendToUser($user, [
                'title' => $notification->title,
                'body' => $notification->message,
                'url' => $url,
                'tag' => $notification->type,
            ]);

            // Delivered if at least one device accepted it; otherwise mark failed.
            if ($result['sent'] > 0) {
                $delivery->update([
                    'status' => NotificationDeliveryStatus::Delivered->value,
                    'delivered_at' => now(),
                ]);
            } else {
                $delivery->update([
                    'status' => NotificationDeliveryStatus::Failed->value,
                    'failure_reason' => 'No active push subscriptions accepted the message.',
                ]);
            }
        } catch (Throwable $throwable) {
            $delivery->update([
                'status' => NotificationDeliveryStatus::Failed->value,
                'failure_reason' => mb_substr($throwable->getMessage(), 0, 65535),
            ]);

            throw $throwable;
        }
    }
}
