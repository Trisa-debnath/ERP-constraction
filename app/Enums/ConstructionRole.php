<?php

namespace App\Enums;

enum ConstructionRole: string
{
    case SuperAdministrator = 'Super Administrator';
    case SiteManager = 'Site Manager';
    case SiteOfficeAdmin = 'Site Office Admin';
    case InventoryManager = 'Inventory Manager';
    case HrAttendanceOfficer = 'HR / Attendance Officer';
    case Supervisor = 'Supervisor';
    case ReportingUser = 'Reporting User';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
