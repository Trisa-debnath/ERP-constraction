<?php

namespace App\Modules\Notifications\Services;

use App\Enums\NotificationChannel;
use App\Enums\NotificationType;
use App\Models\NotificationPreference;
use App\Models\User;
use Illuminate\Support\Collection;

class NotificationPreferenceService
{
    public function channelMatrixFor(User $user, ?int $siteId = null): array
    {
        $preferences = NotificationPreference::query()
            ->where('user_id', $user->id)
            ->where('site_id', $siteId)
            ->get()
            ->keyBy(fn (NotificationPreference $preference) => $preference->notification_type->value);

        $matrix = [];

        foreach (NotificationType::cases() as $type) {
            $matrix[$type->value] = $this->defaultChannels();

            if ($siteId !== null) {
                $global = NotificationPreference::query()
                    ->where('user_id', $user->id)
                    ->whereNull('site_id')
                    ->where('notification_type', $type->value)
                    ->first();

                if ($global) {
                    $matrix[$type->value] = $this->channelsFromPreference($global);
                }
            }

            if ($preferences->has($type->value)) {
                $matrix[$type->value] = $this->channelsFromPreference($preferences->get($type->value));
            }
        }

        return $matrix;
    }

    public function enabledChannelsFor(User $user, NotificationType $type, ?int $siteId = null): array
    {
        $sitePreference = null;

        if ($siteId !== null) {
            $sitePreference = NotificationPreference::query()
                ->where('user_id', $user->id)
                ->where('site_id', $siteId)
                ->where('notification_type', $type->value)
                ->first();
        }

        if ($sitePreference) {
            return $this->channelsFromPreference($sitePreference);
        }

        $globalPreference = NotificationPreference::query()
            ->where('user_id', $user->id)
            ->whereNull('site_id')
            ->where('notification_type', $type->value)
            ->first();

        if ($globalPreference) {
            return $this->channelsFromPreference($globalPreference);
        }

        return $this->defaultChannels();
    }

    public function updateFor(User $user, ?int $siteId, array $preferences): void
    {
        foreach (NotificationType::cases() as $type) {
            $channels = $preferences[$type->value] ?? [];

            NotificationPreference::query()->updateOrCreate(
                [
                    'user_id' => $user->id,
                    'site_id' => $siteId,
                    'notification_type' => $type->value,
                ],
                [
                    'in_app_enabled' => (bool) ($channels[NotificationChannel::InApp->value] ?? true),
                    'email_enabled' => (bool) ($channels[NotificationChannel::Email->value] ?? true),
                    'sms_enabled' => (bool) ($channels[NotificationChannel::Sms->value] ?? false),
                    'whatsapp_enabled' => (bool) ($channels[NotificationChannel::WhatsApp->value] ?? false),
                    'push_enabled' => (bool) ($channels[NotificationChannel::Push->value] ?? false),
                ]
            );
        }
    }

    public function notificationTypes(): array
    {
        return NotificationType::options();
    }

    /**
     * Turn the Push channel on/off for every notification type (global scope).
     * Used by the "Enable Notifications" button so subscribing a device also
     * opts the user into push delivery. Other channel settings are preserved.
     */
    public function setPushEnabledForAll(User $user, bool $enabled): void
    {
        foreach (NotificationType::cases() as $type) {
            NotificationPreference::query()->updateOrCreate(
                [
                    'user_id' => $user->id,
                    'site_id' => null,
                    'notification_type' => $type->value,
                ],
                [
                    'push_enabled' => $enabled,
                ]
            );
        }
    }

    public function implementedChannels(): Collection
    {
        return collect(NotificationChannel::cases())->filter(fn (NotificationChannel $channel) => $channel->isImplemented())->values();
    }

    private function defaultChannels(): array
    {
        return [
            NotificationChannel::InApp->value => true,
            NotificationChannel::Email->value => true,
            NotificationChannel::Sms->value => false,
            NotificationChannel::WhatsApp->value => false,
            NotificationChannel::Push->value => false,
        ];
    }

    private function channelsFromPreference(NotificationPreference $preference): array
    {
        return [
            NotificationChannel::InApp->value => $preference->in_app_enabled,
            NotificationChannel::Email->value => $preference->email_enabled,
            NotificationChannel::Sms->value => $preference->sms_enabled,
            NotificationChannel::WhatsApp->value => $preference->whatsapp_enabled,
            NotificationChannel::Push->value => $preference->push_enabled,
        ];
    }
}
