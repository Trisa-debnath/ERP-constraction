<?php

namespace App\Modules\Maintenance\Services\Reports;

use App\Models\EquipmentMaintenancePlan;
use App\Models\EquipmentMaintenanceRecord;
use App\Repositories\EquipmentRepository;
use App\Repositories\SiteRepository;
use Carbon\Carbon;

class MaintenanceUpcomingReportService
{
    public function build(array $filters, $user): array
    {
        $accessibleIds = EquipmentRepository::accessibleQuery($user)->select('equipment.id')->pluck('id');

        // Upcoming from maintenance plans (next_due_date)
        $plans = EquipmentMaintenancePlan::query()
            ->with(['equipment.category', 'site'])
            ->whereIn('equipment_id', $accessibleIds)
            ->where('is_active', true)
            ->when(filled($filters['site_id'] ?? null), fn ($q) => $q->where('site_id', $filters['site_id']))
            ->when(filled($filters['equipment_id'] ?? null), fn ($q) => $q->where('equipment_id', $filters['equipment_id']))
            ->get();

        // Upcoming from maintenance records (next_service_date)
        $records = EquipmentMaintenanceRecord::query()
            ->with(['equipment.category', 'site'])
            ->whereIn('equipment_id', $accessibleIds)
            ->whereNotNull('next_service_date')
            ->when(filled($filters['site_id'] ?? null), fn ($q) => $q->where('site_id', $filters['site_id']))
            ->when(filled($filters['equipment_id'] ?? null), fn ($q) => $q->where('equipment_id', $filters['equipment_id']))
            ->latest('service_date')
            ->get()
            ->unique('equipment_id');

        $today = Carbon::today();

        $upcomingItems = collect();

        foreach ($plans as $plan) {
            $dueDate       = $plan->next_due_date;
            $daysRemaining = $dueDate ? $today->diffInDays($dueDate, false) : null;

            $upcomingItems->push([
                'equipment'     => $plan->equipment,
                'site'          => $plan->site?->site_name ?? '—',
                'next_due'      => $dueDate?->toDateString() ?? '—',
                'days_remaining' => $daysRemaining,
                'service_type'  => str($plan->maintenance_type ?? 'maintenance')->replace('_', ' ')->title()->toString(),
                'source'        => 'Plan: '.$plan->plan_name,
                'is_overdue'    => $dueDate && $dueDate->isPast(),
            ]);
        }

        foreach ($records as $record) {
            $dueDate       = $record->next_service_date;
            $daysRemaining = $dueDate ? $today->diffInDays($dueDate, false) : null;

            $upcomingItems->push([
                'equipment'     => $record->equipment,
                'site'          => $record->site?->site_name ?? '—',
                'next_due'      => $dueDate?->toDateString() ?? '—',
                'days_remaining' => $daysRemaining,
                'service_type'  => str($record->maintenance_type ?? 'maintenance')->replace('_', ' ')->title()->toString(),
                'source'        => 'Last: '.$record->maintenance_number,
                'is_overdue'    => $dueDate && $dueDate->isPast(),
            ]);
        }

        $upcomingItems = $upcomingItems
            ->sortBy(fn ($item) => $item['days_remaining'] ?? PHP_INT_MAX)
            ->values();

        return [
            'summary' => [
                'total'          => $upcomingItems->count(),
                'overdue'        => $upcomingItems->where('is_overdue', true)->count(),
                'due_this_week'  => $upcomingItems->filter(fn ($i) => ! $i['is_overdue'] && ($i['days_remaining'] ?? PHP_INT_MAX) <= 7)->count(),
                'due_this_month' => $upcomingItems->filter(fn ($i) => ! $i['is_overdue'] && ($i['days_remaining'] ?? PHP_INT_MAX) <= 30)->count(),
            ],
            'upcomingItems' => $upcomingItems,
            'sites'         => SiteRepository::accessibleQuery($user)->orderBy('site_name')->get(),
        ];
    }

    public function exportData(array $filters, $user): array
    {
        $report = $this->build($filters, $user);

        return [
            'title'   => 'Upcoming Maintenance Report',
            'summary' => [
                'Total Scheduled'  => $report['summary']['total'],
                'Overdue'          => $report['summary']['overdue'],
                'Due This Week'    => $report['summary']['due_this_week'],
                'Due This Month'   => $report['summary']['due_this_month'],
            ],
            'headings'  => ['Equipment', 'Site', 'Next Due Date', 'Days Remaining', 'Service Type', 'Source'],
            'rows'      => $report['upcomingItems']->map(fn ($item) => [
                $item['equipment']?->equipment_name ?? '—',
                $item['site'],
                $item['next_due'],
                $item['is_overdue'] ? 'OVERDUE' : ($item['days_remaining'] !== null ? $item['days_remaining'].' days' : '—'),
                $item['service_type'],
                $item['source'],
            ])->values()->all(),
            'row_count' => $report['upcomingItems']->count(),
        ];
    }
}
