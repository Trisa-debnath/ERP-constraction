<?php

namespace App\Modules\Reporting\Services;

use App\Enums\InventoryTransactionType;
use App\Enums\MaterialTransferStatus;
use App\Enums\StockAlertStatus;
use App\Models\InventoryTransaction;
use App\Models\MaterialTransfer;
use App\Models\ReportExport;
use App\Models\SiteMaterialStock;
use App\Models\StockAlert;
use App\Repositories\SiteRepository;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;

class InventoryReportService
{
    public function build(array $filters, $user): array
    {
        $siteIds = SiteRepository::accessibleQuery($user)->pluck('sites.id')->all();
        $transactionQuery = $this->baseTransactionQuery($filters, $siteIds);
        $transferQuery = $this->baseTransferQuery($filters, $siteIds);
        $cacheKey = 'reports:inventory:summary:'.$user->id.':'.md5(json_encode($filters).json_encode($siteIds));

        $summary = Cache::remember($cacheKey, now()->addMinutes(5), function () use ($transactionQuery, $transferQuery, $filters, $siteIds) {
            $alertCount = StockAlert::query()
                ->whereIn('site_id', $siteIds ?: [0])
                ->when(filled($filters['site_id'] ?? null), fn ($builder) => $builder->where('site_id', $filters['site_id']))
                ->whereIn('status', [StockAlertStatus::Open->value, StockAlertStatus::Acknowledged->value])
                ->count();

            return [
                'transactions' => (clone $transactionQuery)->count(),
                'quantity_in' => round((float) ((clone $transactionQuery)->sum('quantity_in') ?? 0), 3),
                'quantity_out' => round((float) ((clone $transactionQuery)->sum('quantity_out') ?? 0), 3),
                'low_stock_alerts' => $alertCount,
                'transfers_in_transit' => (clone $transferQuery)->whereIn('status', [MaterialTransferStatus::InTransit->value, MaterialTransferStatus::PartiallyReceived->value])->count(),
            ];
        });

        return [
            'summary' => $summary,
            'stockStatus' => $this->stockStatus($filters, $siteIds),
            'materialConsumption' => $this->materialConsumption($transactionQuery),
            'transfers' => $transferQuery
                ->with(['sourceSite.project', 'destinationSite.project', 'requester'])
                ->latest('transfer_date')
                ->latest('id')
                ->paginate(10, ['*'], 'transfers_page')
                ->withQueryString(),
            'alerts' => StockAlert::query()
                ->with(['site.project', 'store', 'material'])
                ->whereIn('site_id', $siteIds ?: [0])
                ->when(filled($filters['site_id'] ?? null), fn ($builder) => $builder->where('site_id', $filters['site_id']))
                ->latest('detected_at')
                ->limit(10)
                ->get(),
        ];
    }

    public function exportData(array $filters, $user): array
    {
        $transactions = $this->transactionQuery($filters, $user)
            ->with(['site', 'store', 'material'])
            ->latest('transaction_date')
            ->get();

        return [
            'title' => 'Inventory, Consumption, and Transfer Report',
            'summary' => [
                'Transactions' => $transactions->count(),
                'Quantity In' => round((float) $transactions->sum('quantity_in'), 3),
                'Quantity Out' => round((float) $transactions->sum('quantity_out'), 3),
            ],
            'headings' => ['Date', 'Site', 'Store', 'Material', 'Type', 'Quantity In', 'Quantity Out', 'Balance After'],
            'rows' => $transactions->map(fn (InventoryTransaction $transaction) => [
                optional($transaction->transaction_date)->format('Y-m-d H:i'),
                $transaction->site?->site_name ?? '—',
                $transaction->store?->store_name ?? '—',
                $transaction->material?->material_name ?? '—',
                str($transaction->transaction_type?->value ?? $transaction->transaction_type)->replace('_', ' ')->title()->toString(),
                $transaction->quantity_in,
                $transaction->quantity_out,
                $transaction->balance_after,
            ])->all(),
            'row_count' => $transactions->count(),
        ];
    }

    public function recentExports($user)
    {
        return ReportExport::query()
            ->where('report_type', 'inventory')
            ->where('requested_by', $user->id)
            ->latest('requested_at')
            ->limit(6)
            ->get();
    }

    public function transactionQuery(array $filters, $user): Builder
    {
        $siteIds = SiteRepository::accessibleQuery($user)->pluck('sites.id')->all();

        return $this->baseTransactionQuery($filters, $siteIds);
    }

    private function baseTransactionQuery(array $filters, array $siteIds): Builder
    {
        return InventoryTransaction::query()
            ->whereIn('site_id', $siteIds ?: [0])
            ->when(filled($filters['site_id'] ?? null), fn ($builder) => $builder->where('site_id', $filters['site_id']))
            ->when(filled($filters['store_id'] ?? null), fn ($builder) => $builder->where('store_id', $filters['store_id']))
            ->when(filled($filters['material_id'] ?? null), fn ($builder) => $builder->where('material_id', $filters['material_id']))
            ->when(filled($filters['transaction_type'] ?? null), fn ($builder) => $builder->where('transaction_type', $filters['transaction_type']))
            ->when(filled($filters['date_from'] ?? null), fn ($builder) => $builder->whereDate('transaction_date', '>=', $filters['date_from']))
            ->when(filled($filters['date_to'] ?? null), fn ($builder) => $builder->whereDate('transaction_date', '<=', $filters['date_to']));
    }

    private function baseTransferQuery(array $filters, array $siteIds)
    {
        return MaterialTransfer::query()
            ->where(function ($builder) use ($siteIds, $filters) {
                if (filled($filters['site_id'] ?? null)) {
                    $builder->where('source_site_id', $filters['site_id'])
                        ->orWhere('destination_site_id', $filters['site_id']);

                    return;
                }

                $builder->whereIn('source_site_id', $siteIds ?: [0])
                    ->orWhereIn('destination_site_id', $siteIds ?: [0]);
            })
            ->when(filled($filters['transfer_status'] ?? null), fn ($builder) => $builder->where('status', $filters['transfer_status']))
            ->when(filled($filters['date_from'] ?? null), fn ($builder) => $builder->whereDate('transfer_date', '>=', $filters['date_from']))
            ->when(filled($filters['date_to'] ?? null), fn ($builder) => $builder->whereDate('transfer_date', '<=', $filters['date_to']));
    }

    private function stockStatus(array $filters, array $siteIds): Collection
    {
        return SiteMaterialStock::query()
            ->with(['site.project', 'store', 'material'])
            ->whereIn('site_id', $siteIds ?: [0])
            ->when(filled($filters['site_id'] ?? null), fn ($builder) => $builder->where('site_id', $filters['site_id']))
            ->when(filled($filters['store_id'] ?? null), fn ($builder) => $builder->where('store_id', $filters['store_id']))
            ->when(filled($filters['material_id'] ?? null), fn ($builder) => $builder->where('material_id', $filters['material_id']))
            ->orderByDesc('last_transaction_at')
            ->limit(20)
            ->get();
    }

    private function materialConsumption($transactionQuery): Collection
    {
        return (clone $transactionQuery)
            ->with('material')
            ->where('transaction_type', InventoryTransactionType::MaterialIssue->value)
            ->get()
            ->groupBy('material_id')
            ->map(function (Collection $group) {
                $material = $group->first()?->material;

                return [
                    'material' => $material?->material_name ?? '—',
                    'code' => $material?->material_code ?? '—',
                    'consumed' => round((float) $group->sum('quantity_out'), 3),
                    'transactions' => $group->count(),
                ];
            })
            ->sortByDesc('consumed')
            ->values()
            ->take(15);
    }
}
