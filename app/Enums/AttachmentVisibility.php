<?php

namespace App\Enums;

enum AttachmentVisibility: string
{
    case Private = 'private';
    case SiteUsers = 'site_users';
    case OrganizationUsers = 'organization_users';
    case PublicLink = 'public_link';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::Private->value => 'Private',
            self::SiteUsers->value => 'Site Users',
            self::OrganizationUsers->value => 'Company Users',
            self::PublicLink->value => 'Public Link',
        ];
    }
}
