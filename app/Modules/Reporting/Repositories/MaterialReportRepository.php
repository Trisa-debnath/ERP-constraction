<?php

namespace App\Modules\Reporting\Repositories;

use App\Enums\ApprovalDecision;
use App\Enums\InventoryTransactionType;
use App\Models\InventoryTransaction;
use App\Models\MaterialIssueRequest;
use App\Models\MaterialTransfer;
use App\Models\PurchaseReceipt;
use App\Models\SiteMaterialStock;
use App\Models\StockAdjustment;
use App\Modules\Reporting\DTOs\MaterialReportFilterDTO;
use App\Repositories\SiteRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class MaterialReportRepository
{
    public function accessibleSiteIds($user): array
    {
        return SiteRepository::accessibleQuery($user)->pluck('sites.id')->all();
    }

    public function inventoryTransactions(MaterialReportFilterDTO $filters, $user): Collection
    {
        $query = InventoryTransaction::query()
            ->with(['site.project', 'store', 'material.category', 'material.unit', 'creator', 'approver'])
            ->whereIn('site_id', $this->accessibleSiteIds($user) ?: [0]);

        $this->applyProjectSiteStoreMaterialFilters($query, $filters);

        if ($filters->dateFrom) {
            $query->whereDate('transaction_date', '>=', $filters->dateFrom);
        }

        if ($filters->dateTo) {
            $query->whereDate('transaction_date', '<=', $filters->dateTo);
        }

        return $query->orderBy('transaction_date')->orderBy('id')->get();
    }

    public function inventoryTransactionsUntil(MaterialReportFilterDTO $filters, $user, string $date): Collection
    {
        $query = InventoryTransaction::query()
            ->with(['site.project', 'store', 'material.category', 'material.unit', 'creator', 'approver'])
            ->whereIn('site_id', $this->accessibleSiteIds($user) ?: [0])
            ->whereDate('transaction_date', '<=', $date);

        $this->applyProjectSiteStoreMaterialFilters($query, $filters);

        return $query->orderBy('transaction_date')->orderBy('id')->get();
    }

    public function inventoryTransactionsBefore(MaterialReportFilterDTO $filters, $user, ?string $date): Collection
    {
        $query = InventoryTransaction::query()
            ->with(['site.project', 'store', 'material.category', 'material.unit', 'creator', 'approver'])
            ->whereIn('site_id', $this->accessibleSiteIds($user) ?: [0]);

        $this->applyProjectSiteStoreMaterialFilters($query, $filters);

        if ($date) {
            $query->whereDate('transaction_date', '<', $date);
        }

        return $query->orderBy('transaction_date')->orderBy('id')->get();
    }

    public function siteStocks(MaterialReportFilterDTO $filters, $user): Collection
    {
        $query = SiteMaterialStock::query()
            ->with(['site.project', 'store', 'material.category', 'material.unit'])
            ->whereIn('site_id', $this->accessibleSiteIds($user) ?: [0]);

        $this->applyProjectSiteStoreMaterialFilters($query, $filters);

        return $query->orderBy('site_id')->orderBy('store_id')->orderBy('material_id')->get();
    }

    public function purchaseReceipts(MaterialReportFilterDTO $filters, $user): Collection
    {
        $query = PurchaseReceipt::query()
            ->with(['site.project', 'store', 'supplier', 'items.material.unit'])
            ->whereIn('site_id', $this->accessibleSiteIds($user) ?: [0]);

        $this->applyProjectSiteStoreMaterialFilters($query, $filters);

        if ($filters->supplierId) {
            $query->where('supplier_id', $filters->supplierId);
        }

        if ($filters->dateFrom) {
            $query->whereDate('received_date', '>=', $filters->dateFrom);
        }

        if ($filters->dateTo) {
            $query->whereDate('received_date', '<=', $filters->dateTo);
        }

        return $query->latest('received_date')->latest('id')->get();
    }

    public function materialIssues(MaterialReportFilterDTO $filters, $user): Collection
    {
        $query = MaterialIssueRequest::query()
            ->with([
                'site.project',
                'store',
                'requester',
                'siteManagerApprover',
                'items.material.unit',
            ])
            ->whereIn('site_id', $this->accessibleSiteIds($user) ?: [0]);

        $this->applyProjectSiteStoreMaterialFilters($query, $filters);

        if ($filters->status) {
            $query->where('status', $filters->status);
        }

        if ($filters->dateFrom) {
            $query->whereDate('issue_date', '>=', $filters->dateFrom);
        }

        if ($filters->dateTo) {
            $query->whereDate('issue_date', '<=', $filters->dateTo);
        }

        return $query->latest('issue_date')->latest('id')->get();
    }

    public function materialTransfers(MaterialReportFilterDTO $filters, $user): Collection
    {
        $siteIds = $this->accessibleSiteIds($user);

        $query = MaterialTransfer::query()
            ->with([
                'sourceSite.project',
                'sourceStore',
                'destinationSite.project',
                'destinationStore',
                'requester',
                'approver',
                'items.material.unit',
            ])
            ->where(function (Builder $builder) use ($siteIds) {
                $builder
                    ->whereIn('source_site_id', $siteIds ?: [0])
                    ->orWhereIn('destination_site_id', $siteIds ?: [0]);
            });

        if ($filters->sourceProjectId) {
            $query->whereHas('sourceSite', fn (Builder $builder) => $builder->where('project_id', $filters->sourceProjectId));
        }

        if ($filters->sourceSiteId) {
            $query->where('source_site_id', $filters->sourceSiteId);
        }

        if ($filters->sourceStoreId) {
            $query->where('source_store_id', $filters->sourceStoreId);
        }

        if ($filters->destinationProjectId) {
            $query->whereHas('destinationSite', fn (Builder $builder) => $builder->where('project_id', $filters->destinationProjectId));
        }

        if ($filters->destinationSiteId) {
            $query->where('destination_site_id', $filters->destinationSiteId);
        }

        if ($filters->destinationStoreId) {
            $query->where('destination_store_id', $filters->destinationStoreId);
        }

        if ($filters->materialId) {
            $query->whereHas('items', fn (Builder $builder) => $builder->where('material_id', $filters->materialId));
        }

        if ($filters->status) {
            $query->where('status', $filters->status);
        }

        if ($filters->dateFrom) {
            $query->whereDate('transfer_date', '>=', $filters->dateFrom);
        }

        if ($filters->dateTo) {
            $query->whereDate('transfer_date', '<=', $filters->dateTo);
        }

        return $query->latest('transfer_date')->latest('id')->get();
    }

    public function stockAdjustments(MaterialReportFilterDTO $filters, $user): Collection
    {
        $query = StockAdjustment::query()
            ->with(['site.project', 'store', 'requester', 'approver', 'items.material.unit'])
            ->whereIn('site_id', $this->accessibleSiteIds($user) ?: [0]);

        $this->applyProjectSiteStoreMaterialFilters($query, $filters);

        if ($filters->status) {
            $query->where('status', $filters->status);
        }

        if ($filters->dateFrom) {
            $query->whereDate('adjustment_date', '>=', $filters->dateFrom);
        }

        if ($filters->dateTo) {
            $query->whereDate('adjustment_date', '<=', $filters->dateTo);
        }

        return $query->latest('adjustment_date')->latest('id')->get();
    }

    public function approvedStatus(): string
    {
        return ApprovalDecision::Approved->value;
    }

    private function applyProjectSiteStoreMaterialFilters(Builder $query, MaterialReportFilterDTO $filters): void
    {
        if ($filters->projectId) {
            $query->whereHas('site', fn (Builder $builder) => $builder->where('project_id', $filters->projectId));
        }

        if ($filters->siteId) {
            $query->where('site_id', $filters->siteId);
        }

        if ($filters->storeId) {
            $query->where('store_id', $filters->storeId);
        }

        if ($filters->materialId) {
            $query->where('material_id', $filters->materialId);
        }

        if ($filters->materialCategoryId) {
            $query->whereHas('material', fn (Builder $builder) => $builder->where('category_id', $filters->materialCategoryId));
        }
    }
}
