<?php

namespace App\Enums;

enum ProjectSiteReportType: string
{
    case DashboardOverview = 'dashboard_overview';
    case ProjectBreakdown = 'project_breakdown';
    case SiteBreakdown = 'site_breakdown';
    case CostSummary = 'cost_summary';
    case DelayedSites = 'delayed_sites';

    public function label(): string
    {
        return match ($this) {
            self::DashboardOverview => 'Dashboard Overview',
            self::ProjectBreakdown => 'Project Breakdown',
            self::SiteBreakdown => 'Site Breakdown',
            self::CostSummary => 'Cost Summary',
            self::DelayedSites => 'Delayed Sites',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::DashboardOverview => 'Review portfolio-wide site performance, latest progress, store coverage, and combined cost visibility.',
            self::ProjectBreakdown => 'Compare site volume, progress performance, and total cost rolled up project by project.',
            self::SiteBreakdown => 'Track each site with its manager, stores, latest progress, and combined operational cost.',
            self::CostSummary => 'Focus strictly on material, equipment, maintenance, labor, and other costs by project and site.',
            self::DelayedSites => 'Highlight sites that are behind their planned schedule based on expected timeline versus actual latest progress.',
        };
    }

    public function exportKey(): string
    {
        return 'project_site_'.$this->value;
    }

    public static function default(): self
    {
        return self::DashboardOverview;
    }

    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $type) => [$type->value => $type->label()])->all();
    }
}
