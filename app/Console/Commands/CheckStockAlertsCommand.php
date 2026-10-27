<?php

namespace App\Console\Commands;

use App\Models\SiteMaterialStock;
use App\Modules\Inventory\Services\InventoryAlertService;
use Illuminate\Console\Command;

class CheckStockAlertsCommand extends Command
{
    protected $signature = 'inventory:check-stock-alerts';

    protected $description = 'Check all stock levels against reorder levels and generate alerts.';

    public function handle(InventoryAlertService $inventoryAlertService): int
    {
        $stocks = SiteMaterialStock::query()
            ->with(['site', 'store', 'material'])
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->where('reorder_level', '>', 0)
                        ->whereColumn('quantity_on_hand', '<=', 'reorder_level');
                })->orWhere('quantity_on_hand', '<=', 0);
            })
            ->get();

        $synced = 0;

        foreach ($stocks as $stock) {
            $inventoryAlertService->syncForStock($stock);
            $synced++;
        }

        $this->info("Checked {$stocks->count()} stock records, synced {$synced} alerts.");

        return self::SUCCESS;
    }
}
