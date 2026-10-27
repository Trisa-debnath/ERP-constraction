<?php

namespace App\Enums;

enum ReportExportFormat: string
{
    case Pdf = 'pdf';
    case Excel = 'excel';
    case Csv = 'csv';

    public static function options(): array
    {
        return [
            self::Pdf->value => 'PDF',
            self::Excel->value => 'Excel',
            self::Csv->value => 'CSV',
        ];
    }
}
