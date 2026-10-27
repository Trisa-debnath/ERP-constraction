<?php

namespace App\Enums;

enum NotificationDeliveryStatus: string
{
    case Queued = 'queued';
    case Sent = 'sent';
    case Delivered = 'delivered';
    case Failed = 'failed';
    case Read = 'read';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::Queued->value => 'Queued',
            self::Sent->value => 'Sent',
            self::Delivered->value => 'Delivered',
            self::Failed->value => 'Failed',
            self::Read->value => 'Read',
        ];
    }
}
