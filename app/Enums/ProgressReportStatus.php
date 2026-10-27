<?php

namespace App\Enums;

enum ProgressReportStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case UnderReview = 'under_review';
    case Returned = 'returned';
    case Approved = 'approved';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::Draft->value => 'Draft',
            self::Submitted->value => 'Submitted',
            self::UnderReview->value => 'Under Review',
            self::Returned->value => 'Returned',
            self::Approved->value => 'Approved',
        ];
    }
}
