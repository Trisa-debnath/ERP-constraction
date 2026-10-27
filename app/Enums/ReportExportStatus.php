<?php

namespace App\Enums;

enum ReportExportStatus: string
{
    case Queued = 'queued';
    case Processing = 'processing';
    case Completed = 'completed';
    case Failed = 'failed';

    public static function options(): array
    {
        return [
            self::Queued->value => 'Queued',
            self::Processing->value => 'Processing',
            self::Completed->value => 'Completed',
            self::Failed->value => 'Failed',
        ];
    }
}
