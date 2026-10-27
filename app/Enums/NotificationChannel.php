<?php

namespace App\Enums;

enum NotificationChannel: string
{
    case InApp = 'in_app';
    case Email = 'email';
    case Sms = 'sms';
    case WhatsApp = 'whatsapp';
    case Push = 'push';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::InApp->value => 'In App',
            self::Email->value => 'Email',
            self::Sms->value => 'SMS',
            self::WhatsApp->value => 'WhatsApp',
            self::Push->value => 'Push',
        ];
    }

    public function isImplemented(): bool
    {
        return in_array($this, [self::InApp, self::Email, self::Push], true);
    }
}
