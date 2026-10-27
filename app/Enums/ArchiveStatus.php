<?php

namespace App\Enums;

enum ArchiveStatus: string
{
    case Pending = 'pending';
    case Filed = 'filed';
    case Superseded = 'superseded';
    case Voided = 'voided';

    public static function options(): array
    {
        return [
            self::Pending->value => 'Pending',
            self::Filed->value => 'Filed',
            self::Superseded->value => 'Superseded',
            self::Voided->value => 'Voided',
        ];
    }
}
