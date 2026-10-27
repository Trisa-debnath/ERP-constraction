<?php

namespace App\Modules\Inventory\Services;

use App\Enums\StockAlertStatus;
use App\Enums\StockAlertType;
use App\Models\SiteMaterialStock;
use App\Models\StockAlert;
use App\Modules\Notifications\Services\ConstructionNotificationService;

class InventoryAlertService
{
    public function syncForStock(SiteMaterialStock $stock): void
    {
        $stock->loadMissing(['site', 'store', 'material']);

        $activeType = $this->detectAlertType($stock);
        $threshold = $this->thresholdFor($stock, $activeType);

        StockAlert::query()
            ->where('store_id', $stock->store_id)
            ->where('material_id', $stock->material_id)
            ->whereIn('status', [StockAlertStatus::Open->value, StockAlertStatus::Acknowledged->value])
            ->get()
            ->each(function (StockAlert $alert) use ($activeType) {
                if ($activeType !== null && $alert->alert_type === $activeType) {
                    return;
                }

                $alert->update([
                    'status' => StockAlertStatus::Resolved,
                    'resolved_at' => now(),
                    'resolution_notes' => __('Inventory level returned to an acceptable range.'),
                ]);
            });

        if ($activeType === null) {
            return;
        }

        $alert = StockAlert::query()->updateOrCreate(
            [
                'store_id' => $stock->store_id,
                'material_id' => $stock->material_id,
                'alert_type' => $activeType->value,
                'status' => StockAlertStatus::Open->value,
            ],
            [
                'site_id' => $stock->site_id,
                'quantity_on_hand' => $stock->quantity_on_hand,
                'threshold_quantity' => $threshold,
                'detected_at' => now(),
                'acknowledged_by' => null,
                'acknowledged_at' => null,
                'resolved_at' => null,
                'resolution_notes' => null,
            ]
        );

        app(ConstructionNotificationService::class)->notifyLowStockAlert($alert);
    }

    public function acknowledge(StockAlert $alert, int $actorId): StockAlert
    {
        $alert->update([
            'status' => StockAlertStatus::Acknowledged,
            'acknowledged_by' => $actorId,
            'acknowledged_at' => now(),
        ]);

        return $alert->fresh(['site', 'store', 'material']);
    }

    public function resolve(StockAlert $alert, int $actorId, ?string $notes = null): StockAlert
    {
        $alert->update([
            'status' => StockAlertStatus::Resolved,
            'acknowledged_by' => $actorId,
            'acknowledged_at' => $alert->acknowledged_at ?? now(),
            'resolved_at' => now(),
            'resolution_notes' => $notes,
        ]);

        return $alert->fresh(['site', 'store', 'material']);
    }

    public function ignore(StockAlert $alert, int $actorId, ?string $notes = null): StockAlert
    {
        $alert->update([
            'status' => StockAlertStatus::Ignored,
            'acknowledged_by' => $actorId,
            'acknowledged_at' => $alert->acknowledged_at ?? now(),
            'resolved_at' => now(),
            'resolution_notes' => $notes,
        ]);

        return $alert->fresh(['site', 'store', 'material']);
    }

    private function detectAlertType(SiteMaterialStock $stock): ?StockAlertType
    {
        $quantity = (float) $stock->quantity_on_hand;
        $reorder = (float) $stock->reorder_level;
        $maximum = $stock->maximum_stock_level !== null ? (float) $stock->maximum_stock_level : null;

        if ($quantity <= 0.0) {
            return StockAlertType::OutOfStock;
        }

        if ($reorder > 0 && $quantity <= $reorder) {
            return StockAlertType::LowStock;
        }

        if ($maximum !== null && $quantity > $maximum) {
            return StockAlertType::ExcessStock;
        }

        return null;
    }

    private function thresholdFor(SiteMaterialStock $stock, ?StockAlertType $type): ?string
    {
        return match ($type) {
            StockAlertType::LowStock, StockAlertType::OutOfStock => $stock->reorder_level,
            StockAlertType::ExcessStock => $stock->maximum_stock_level,
            default => null,
        };
    }
}
