<?php

namespace App\Modules\Occupancy\Services;

use App\Enums\OccupancyStatus;
use App\Enums\OccupantType;
use App\Enums\RecordStatus;
use App\Modules\Occupancy\DTOs\OccupancyReportFilterDTO;
use App\Modules\Reporting\Services\ReportExportService;
use App\Repositories\OccupancyAllocationRepository;
use App\Repositories\SiteRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class OccupancyReportService
{
    public const SITE_BREAKDOWN = 'site_breakdown';
    public const ALLOCATION_HISTORY = 'allocation_history';

    public function buildSiteBreakdown(array $validated, $user): array
    {
        $filters = OccupancyReportFilterDTO::fromArray($validated);
        $rows = $this->siteBreakdownRows($filters, $user);

        return $this->buildReportPayload(
            type: self::SITE_BREAKDOWN,
            filters: $filters,
            user: $user,
            rows: $rows,
            columns: [
                ['key' => 'site_name', 'label' => 'Site'],
                ['key' => 'project_name', 'label' => 'Project'],
                ['key' => 'occupant_type', 'label' => 'Occupant Type'],
                ['key' => 'occupant_name', 'label' => 'Occupant Name'],
                ['key' => 'occupant_code', 'label' => 'Occupant Code'],
                ['key' => 'contact_number', 'label' => 'Contact Number'],
                ['key' => 'allocation_area', 'label' => 'Allocation Area'],
                ['key' => 'allocated_from', 'label' => 'Allocated From'],
                ['key' => 'expected_release_date', 'label' => 'Expected Release Date'],
                ['key' => 'occupant_status', 'label' => 'Status'],
            ],
            summaryCards: [
                ['label' => 'Active Allocations', 'value' => $rows->count()],
                ['label' => 'Sites Covered', 'value' => $rows->pluck('site_name')->filter()->unique()->count()],
                ['label' => 'Projects Covered', 'value' => $rows->pluck('project_name')->filter()->unique()->count()],
                ['label' => 'Occupant Types', 'value' => $rows->pluck('occupant_type')->filter()->unique()->count()],
            ],
        );
    }

    public function buildAllocationHistory(array $validated, $user): array
    {
        $filters = OccupancyReportFilterDTO::fromArray($validated);
        $rows = $this->allocationHistoryRows($filters, $user);

        return $this->buildReportPayload(
            type: self::ALLOCATION_HISTORY,
            filters: $filters,
            user: $user,
            rows: $rows,
            columns: [
                ['key' => 'occupant_code', 'label' => 'Occupant Code'],
                ['key' => 'occupant_type', 'label' => 'Occupant Type'],
                ['key' => 'occupant_name', 'label' => 'Occupant Name'],
                ['key' => 'site_name', 'label' => 'Site'],
                ['key' => 'allocated_from', 'label' => 'Allocated From'],
                ['key' => 'allocation_area', 'label' => 'Allocation Area'],
                ['key' => 'released_on', 'label' => 'Released On'],
                ['key' => 'allocated_by_name', 'label' => 'Allocated By'],
                ['key' => 'ended_by_name', 'label' => 'Ended By'],
                ['key' => 'allocation_status', 'label' => 'Status'],
            ],
            summaryCards: [
                ['label' => 'Allocation Records', 'value' => $rows->count()],
                ['label' => 'Active Records', 'value' => $rows->where('allocation_status', $this->allocationStatusLabel(OccupancyStatus::Active->value))->count()],
                ['label' => 'Released Records', 'value' => $rows->where('allocation_status', $this->allocationStatusLabel(OccupancyStatus::Ended->value))->count()],
                ['label' => 'Unique Occupants', 'value' => $rows->pluck('occupant_code')->filter()->unique()->count()],
            ],
        );
    }

    public function siteBreakdownTableQuery(array $filters, $user): Builder
    {
        return $this->siteBreakdownQuery(OccupancyReportFilterDTO::fromArray($filters), $user);
    }

    public function allocationHistoryTableQuery(array $filters, $user): Builder
    {
        return $this->allocationHistoryQuery(OccupancyReportFilterDTO::fromArray($filters), $user);
    }

    public function filterOptions($user): array
    {
        $sites = SiteRepository::accessibleQuery($user)->with('project')->orderBy('site_name')->get();

        return [
            'sites' => $sites,
            'occupantTypes' => OccupantType::options(),
            'occupantStatuses' => RecordStatus::options(),
            'allocationStatuses' => OccupancyStatus::options(),
        ];
    }

    public function exportData(string $type, array $validated, $user): array
    {
        $report = $type === self::ALLOCATION_HISTORY
            ? $this->buildAllocationHistory($validated, $user)
            : $this->buildSiteBreakdown($validated, $user);

        $columns = $report['columns'];
        $rows = collect($report['tableRows'])->map(
            fn (array $row) => collect($columns)->map(fn (array $column) => $row[$column['key']] ?? '—')->all()
        )->all();

        return [
            'title' => $report['title'],
            'summary' => collect($report['summaryCards'])->mapWithKeys(fn (array $card) => [$card['label'] => $card['value']])->all(),
            'headings' => collect($columns)->pluck('label')->all(),
            'rows' => $rows,
            'row_count' => count($rows),
        ];
    }

    public function reportDefinition(string $type): array
    {
        return match ($type) {
            self::ALLOCATION_HISTORY => [
                'type' => self::ALLOCATION_HISTORY,
                'pageTitle' => 'Occupancy Reports',
                'title' => 'Allocation History Report',
                'description' => 'Review occupancy allocation, release, and close-out history across all accessible sites.',
                'route' => route('admin.occupancy.reports.allocation-history.index'),
                'printRoute' => route('admin.occupancy.reports.allocation-history.print'),
                'exportKey' => 'occupancy_allocation_history',
            ],
            default => [
                'type' => self::SITE_BREAKDOWN,
                'pageTitle' => 'Occupancy Reports',
                'title' => 'Site Breakdown Report',
                'description' => 'Review which occupants are currently allocated to each accessible site.',
                'route' => route('admin.occupancy.reports.site-breakdown.index'),
                'printRoute' => route('admin.occupancy.reports.site-breakdown.print'),
                'exportKey' => 'occupancy_site_breakdown',
            ],
        };
    }

    public function occupantTypeLabel(?string $value): string
    {
        return OccupantType::options()[$value ?? ''] ?? '—';
    }

    public function recordStatusLabel(?string $value): string
    {
        return RecordStatus::options()[$value ?? ''] ?? '—';
    }

    public function allocationStatusLabel(?string $value): string
    {
        return OccupancyStatus::options()[$value ?? ''] ?? '—';
    }

    private function buildReportPayload(
        string $type,
        OccupancyReportFilterDTO $filters,
        $user,
        Collection $rows,
        array $columns,
        array $summaryCards,
    ): array {
        $definition = $this->reportDefinition($type);
        $filterOptions = $this->filterOptions($user);
        $filterArray = $filters->toArray();

        return [
            'type' => $type,
            'pageTitle' => $definition['pageTitle'],
            'title' => $definition['title'],
            'description' => $definition['description'],
            'filters' => $filterArray,
            'filterSummary' => $this->filterSummary($filters, $filterOptions, $type),
            'filterOptions' => $filterOptions,
            'summaryCards' => $summaryCards,
            'columns' => $columns,
            'tableRows' => $rows->all(),
            'recentExports' => app(ReportExportService::class)->recentFor($definition['exportKey'], $user),
            'exportKey' => $definition['exportKey'],
            'route' => $definition['route'],
            'printRoute' => $definition['printRoute'],
        ];
    }

    private function siteBreakdownRows(OccupancyReportFilterDTO $filters, $user): Collection
    {
        return $this->siteBreakdownQuery($filters, $user)
            ->get()
            ->map(fn ($row) => [
                'site_name' => $row->site_name ?: '—',
                'project_name' => $row->project_name ?: '—',
                'occupant_type' => $this->occupantTypeLabel($row->occupant_type),
                'occupant_name' => $row->occupant_name ?: '—',
                'occupant_code' => $row->occupant_code ?: '—',
                'contact_number' => $row->contact_number ?: '—',
                'allocation_area' => $row->allocation_area ?: '—',
                'allocated_from' => $this->formatDate($row->allocated_from),
                'expected_release_date' => $this->formatDate($row->expected_release_date),
                'occupant_status' => $this->recordStatusLabel($row->occupant_status),
            ])
            ->values();
    }

    private function allocationHistoryRows(OccupancyReportFilterDTO $filters, $user): Collection
    {
        return $this->allocationHistoryQuery($filters, $user)
            ->get()
            ->map(fn ($row) => [
                'occupant_code' => $row->occupant_code ?: '—',
                'occupant_type' => $this->occupantTypeLabel($row->occupant_type),
                'occupant_name' => $row->occupant_name ?: '—',
                'site_name' => $row->site_name ?: '—',
                'allocated_from' => $this->formatDate($row->allocated_from),
                'allocation_area' => $row->allocation_area ?: '—',
                'released_on' => $this->formatDate($row->released_on),
                'allocated_by_name' => $row->allocated_by_name ?: '—',
                'ended_by_name' => $row->ended_by_name ?: '—',
                'allocation_status' => $this->allocationStatusLabel($row->allocation_status),
            ])
            ->values();
    }

    private function siteBreakdownQuery(OccupancyReportFilterDTO $filters, $user): Builder
    {
        return OccupancyAllocationRepository::accessibleQuery($user)
            ->leftJoin('occupants as report_occupants', 'report_occupants.id', '=', 'occupancy_allocations.occupant_id')
            ->leftJoin('sites as report_sites', 'report_sites.id', '=', 'occupancy_allocations.site_id')
            ->leftJoin('projects as report_projects', 'report_projects.id', '=', 'report_sites.project_id')
            ->select([
                'occupancy_allocations.*',
                'report_sites.site_name as site_name',
                'report_projects.project_name as project_name',
                'report_occupants.type as occupant_type',
                'report_occupants.status as occupant_status',
                'report_occupants.occupant_name as occupant_name',
                'report_occupants.occupant_code as occupant_code',
                'report_occupants.contact_number as contact_number',
            ])
            ->where('occupancy_allocations.status', OccupancyStatus::Active->value)
            ->when($filters->siteId, fn (Builder $query) => $query->where('occupancy_allocations.site_id', $filters->siteId))
            ->when($filters->occupantType, fn (Builder $query) => $query->where('report_occupants.type', $filters->occupantType))
            ->when($filters->occupantStatus, fn (Builder $query) => $query->where('report_occupants.status', $filters->occupantStatus))
            ->when($filters->dateFrom, fn (Builder $query) => $query->whereDate('occupancy_allocations.allocated_from', '>=', $filters->dateFrom))
            ->when($filters->dateTo, fn (Builder $query) => $query->whereDate('occupancy_allocations.allocated_from', '<=', $filters->dateTo))
            ->when($filters->search, fn (Builder $query) => $this->applySiteBreakdownSearch($query, $filters->search))
            ->orderBy('report_sites.site_name')
            ->orderBy('report_occupants.occupant_name');
    }

    private function allocationHistoryQuery(OccupancyReportFilterDTO $filters, $user): Builder
    {
        return OccupancyAllocationRepository::accessibleQuery($user)
            ->leftJoin('occupants as report_occupants', 'report_occupants.id', '=', 'occupancy_allocations.occupant_id')
            ->leftJoin('sites as report_sites', 'report_sites.id', '=', 'occupancy_allocations.site_id')
            ->leftJoin('users as report_allocators', 'report_allocators.id', '=', 'occupancy_allocations.allocated_by')
            ->leftJoin('users as report_enders', 'report_enders.id', '=', 'occupancy_allocations.ended_by')
            ->select([
                'occupancy_allocations.*',
                'report_occupants.type as occupant_type',
                'report_occupants.occupant_name as occupant_name',
                'report_occupants.occupant_code as occupant_code',
                'report_sites.site_name as site_name',
                'occupancy_allocations.allocated_to as released_on',
                'report_allocators.name as allocated_by_name',
                'report_enders.name as ended_by_name',
                'occupancy_allocations.status as allocation_status',
            ])
            ->when($filters->siteId, fn (Builder $query) => $query->where('occupancy_allocations.site_id', $filters->siteId))
            ->when($filters->occupantType, fn (Builder $query) => $query->where('report_occupants.type', $filters->occupantType))
            ->when($filters->allocationStatus, fn (Builder $query) => $query->where('occupancy_allocations.status', $filters->allocationStatus))
            ->when($filters->dateFrom, fn (Builder $query) => $query->whereDate('occupancy_allocations.allocated_from', '>=', $filters->dateFrom))
            ->when($filters->dateTo, fn (Builder $query) => $query->whereDate('occupancy_allocations.allocated_from', '<=', $filters->dateTo))
            ->when($filters->releasedFrom, fn (Builder $query) => $query->whereDate('occupancy_allocations.allocated_to', '>=', $filters->releasedFrom))
            ->when($filters->releasedTo, fn (Builder $query) => $query->whereDate('occupancy_allocations.allocated_to', '<=', $filters->releasedTo))
            ->when($filters->search, fn (Builder $query) => $this->applyAllocationHistorySearch($query, $filters->search))
            ->orderByDesc('occupancy_allocations.allocated_from')
            ->orderByDesc('occupancy_allocations.id');
    }

    private function applySiteBreakdownSearch(Builder $query, string $search): Builder
    {
        return $query->where(function (Builder $builder) use ($search) {
            $builder->where('report_sites.site_name', 'like', '%'.$search.'%')
                ->orWhere('report_projects.project_name', 'like', '%'.$search.'%')
                ->orWhere('report_occupants.occupant_name', 'like', '%'.$search.'%')
                ->orWhere('report_occupants.occupant_code', 'like', '%'.$search.'%')
                ->orWhere('report_occupants.contact_number', 'like', '%'.$search.'%')
                ->orWhere('occupancy_allocations.allocation_area', 'like', '%'.$search.'%');
        });
    }

    private function applyAllocationHistorySearch(Builder $query, string $search): Builder
    {
        return $query->where(function (Builder $builder) use ($search) {
            $builder->where('report_sites.site_name', 'like', '%'.$search.'%')
                ->orWhere('report_occupants.occupant_name', 'like', '%'.$search.'%')
                ->orWhere('report_occupants.occupant_code', 'like', '%'.$search.'%')
                ->orWhere('occupancy_allocations.allocation_area', 'like', '%'.$search.'%')
                ->orWhere('report_allocators.name', 'like', '%'.$search.'%')
                ->orWhere('report_enders.name', 'like', '%'.$search.'%')
                ->orWhere('occupancy_allocations.end_reason', 'like', '%'.$search.'%');
        });
    }

    private function filterSummary(OccupancyReportFilterDTO $filters, array $options, string $type): array
    {
        $summary = [];

        if ($filters->siteId) {
            $siteName = $options['sites']->firstWhere('id', $filters->siteId)?->site_name;
            $summary['Site'] = $siteName ?: (string) $filters->siteId;
        }

        if ($filters->occupantType) {
            $summary['Occupant Type'] = $this->occupantTypeLabel($filters->occupantType);
        }

        if ($type === self::SITE_BREAKDOWN && $filters->occupantStatus) {
            $summary['Occupant Status'] = $this->recordStatusLabel($filters->occupantStatus);
        }

        if ($type === self::ALLOCATION_HISTORY && $filters->allocationStatus) {
            $summary['Allocation Status'] = $this->allocationStatusLabel($filters->allocationStatus);
        }

        if ($filters->dateFrom) {
            $summary['Date From'] = $this->formatDate($filters->dateFrom);
        }

        if ($filters->dateTo) {
            $summary['Date To'] = $this->formatDate($filters->dateTo);
        }

        if ($type === self::ALLOCATION_HISTORY && $filters->releasedFrom) {
            $summary['Released From'] = $this->formatDate($filters->releasedFrom);
        }

        if ($type === self::ALLOCATION_HISTORY && $filters->releasedTo) {
            $summary['Released To'] = $this->formatDate($filters->releasedTo);
        }

        if ($filters->search) {
            $summary['Search'] = $filters->search;
        }

        return $summary;
    }

    private function formatDate(mixed $value): string
    {
        return filled($value) ? \Illuminate\Support\Carbon::parse($value)->format('d M Y') : '—';
    }
}
