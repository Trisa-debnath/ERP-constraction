<?php

namespace App\Enums;

enum ApprovalStepApproverType: string
{
    case Role = 'role';
    case User = 'user';
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::Role->value => 'Role',
            self::User->value => 'Named User',
        ];
    }
}
