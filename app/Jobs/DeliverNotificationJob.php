<?php

namespace App\Jobs;

use App\Enums\NotificationChannel;
use App\Enums\NotificationDeliveryStatus;
use App\Mail\OperationalNotificationMail;
use App\Models\NotificationDelivery;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Throwable;

class DeliverNotificationJob implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly int $notificationDeliveryId) {}

    public function handle(): void
    {
        $delivery = NotificationDelivery::query()
            ->with(['notification.user', 'notification.site.project'])
            ->find($this->notificationDeliveryId);

        if (! $delivery || $delivery->channel !== NotificationChannel::Email) {
            return;
        }

        $delivery->update([
            'status' => NotificationDeliveryStatus::Sent->value,
            'attempted_at' => now(),
        ]);

        try {
            if (blank($delivery->recipient)) {
                throw new \RuntimeException('Notification recipient email is missing.');
            }

            Mail::to($delivery->recipient)->send(new OperationalNotificationMail($delivery->notification));

            $delivery->update([
                'status' => NotificationDeliveryStatus::Delivered->value,
                'delivered_at' => now(),
            ]);
        } catch (Throwable $throwable) {
            $delivery->update([
                'status' => NotificationDeliveryStatus::Failed->value,
                'failure_reason' => mb_substr($throwable->getMessage(), 0, 65535),
            ]);

            throw $throwable;
        }
    }
}
