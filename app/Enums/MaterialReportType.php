<?php

namespace App\Enums;

enum MaterialReportType: string
{
    case Stock = 'stock';
    case MaterialCost = 'material_cost';
    case SiteMaterialCost = 'site_material_cost';
    case Receipts = 'receipts';
    case Issues = 'issues';
    case Transfers = 'transfers';
    case Consumption = 'consumption';
    case Wastage = 'wastage';
    case Adjustments = 'adjustments';
    case Valuation = 'valuation';
    case MaterialLedger = 'material_ledger';
    case MaterialMovement = 'material_movement';

    public function label(): string
    {
        return match ($this) {
            self::Stock => 'Stock Report',
            self::MaterialCost => 'Material Cost Report',
            self::SiteMaterialCost => 'Site Material Cost Report',
            self::Receipts => 'Receipt Report',
            self::Issues => 'Issue Report',
            self::Transfers => 'Transfer Report',
            self::Consumption => 'Consumption Report',
            self::Wastage => 'Wastage Report',
            self::Adjustments => 'Adjustment Report',
            self::Valuation => 'Valuation Report',
            self::MaterialLedger => 'Material Ledger Report',
            self::MaterialMovement => 'Material Movement Report',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Stock => 'Show current stock positions, day-level movements, and inventory value by material.',
            self::MaterialCost => 'Review material quantity, average cost, and total inventory cost by material.',
            self::SiteMaterialCost => 'Compare receipt, consumption, wastage, and inventory value across sites.',
            self::Receipts => 'Track purchase receipt quantities, suppliers, approvals, and receipt costs.',
            self::Issues => 'Monitor material issue quantities, returns, and net issuance by request.',
            self::Transfers => 'Follow material transfers between source and destination sites and stores.',
            self::Consumption => 'Summarize opening, received, consumed, returned, wastage, and closing quantities.',
            self::Wastage => 'Review approved and pending wastage movements with reasons and accountability.',
            self::Adjustments => 'Audit stock corrections, adjustment differences, and approval outcomes.',
            self::Valuation => 'Measure stock-on-hand and inventory value at the selected valuation date.',
            self::MaterialLedger => 'Inspect chronological in/out movements and running balance for a single material.',
            self::MaterialMovement => 'Review receipts, issues, returns, transfers, adjustments, and wastage in one movement log.',
        };
    }

    public function routeName(): string
    {
        return match ($this) {
            self::Stock => 'admin.reports.inventory.stock.index',
            self::MaterialCost => 'admin.reports.inventory.material-cost.index',
            self::SiteMaterialCost => 'admin.reports.inventory.site-material-cost.index',
            self::Receipts => 'admin.reports.inventory.receipts.index',
            self::Issues => 'admin.reports.inventory.issues.index',
            self::Transfers => 'admin.reports.inventory.transfers.index',
            self::Consumption => 'admin.reports.inventory.consumption.index',
            self::Wastage => 'admin.reports.inventory.wastage.index',
            self::Adjustments => 'admin.reports.inventory.adjustments.index',
            self::Valuation => 'admin.reports.inventory.valuation.index',
            self::MaterialLedger => 'admin.reports.inventory.material-ledger.index',
            self::MaterialMovement => 'admin.reports.inventory.material-movement.index',
        };
    }

    public function printRouteName(): string
    {
        return str_replace('.index', '.print', $this->routeName());
    }

    public function exportKey(): string
    {
        return 'inventory_'.$this->value;
    }

    public function permissionPrefix(): string
    {
        return 'admin.reports.inventory.'.$this->value;
    }

    public function exportPermission(): string
    {
        return $this->permissionPrefix().'.export';
    }

    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(
            fn (self $type) => [$type->value => $type->label()]
        )->all();
    }
}
