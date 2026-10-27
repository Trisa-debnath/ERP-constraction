<?php

namespace App\Enums;

enum AttachmentCategory: string
{
    case Drawing = 'drawing';
    case Invoice = 'invoice';
    case Photo = 'photo';
    case Report = 'report';
    case Certificate = 'certificate';
    case Contract = 'contract';
    case Receipt = 'receipt';
    case Other = 'other';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::Drawing->value => 'Drawing',
            self::Invoice->value => 'Invoice',
            self::Photo->value => 'Photo',
            self::Report->value => 'Report',
            self::Certificate->value => 'Certificate',
            self::Contract->value => 'Contract',
            self::Receipt->value => 'Receipt',
            self::Other->value => 'Other',
        ];
    }

    public function label(): string
    {
        return self::options()[$this->value];
    }
}
