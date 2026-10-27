<?php

namespace App\Enums;

enum MaterialIssueStatus: string
{
    case Draft = 'draft';
    case PendingSiteManagerApproval = 'pending_site_manager_approval';
    case SiteManagerApproved = 'site_manager_approved';
    case SiteManagerRejected = 'site_manager_rejected';
    case PendingOfficeAdminConfirmation = 'pending_office_admin_confirmation';
    case Confirmed = 'confirmed';
    case Issued = 'issued';
    case Closed = 'closed';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::Draft->value => 'Draft',
            self::PendingSiteManagerApproval->value => 'Pending Site Manager Approval',
            self::SiteManagerApproved->value => 'Site Manager Approved',
            self::SiteManagerRejected->value => 'Site Manager Rejected',
            self::PendingOfficeAdminConfirmation->value => 'Pending Office Admin Confirmation',
            self::Confirmed->value => 'Confirmed',
            self::Issued->value => 'Issued',
            self::Closed->value => 'Closed',
        ];
    }
}
