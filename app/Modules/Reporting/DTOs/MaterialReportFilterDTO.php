<?php

namespace App\Modules\Reporting\DTOs;

class MaterialReportFilterDTO
{
    public function __construct(
        public readonly ?int $projectId = null,
        public readonly ?int $siteId = null,
        public readonly ?int $storeId = null,
        public readonly ?int $materialCategoryId = null,
        public readonly ?int $materialId = null,
        public readonly ?int $supplierId = null,
        public readonly ?int $sourceProjectId = null,
        public readonly ?int $sourceSiteId = null,
        public readonly ?int $sourceStoreId = null,
        public readonly ?int $destinationProjectId = null,
        public readonly ?int $destinationSiteId = null,
        public readonly ?int $destinationStoreId = null,
        public readonly ?string $status = null,
        public readonly ?string $adjustmentType = null,
        public readonly ?string $movementType = null,
        public readonly ?string $dateFrom = null,
        public readonly ?string $dateTo = null,
        public readonly ?string $stockDate = null,
        public readonly ?string $valuationDate = null,
    ) {}

    public static function fromArray(array $filters): self
    {
        return new self(
            projectId: self::nullableInt($filters['project_id'] ?? null),
            siteId: self::nullableInt($filters['site_id'] ?? null),
            storeId: self::nullableInt($filters['store_id'] ?? null),
            materialCategoryId: self::nullableInt($filters['material_category_id'] ?? null),
            materialId: self::nullableInt($filters['material_id'] ?? null),
            supplierId: self::nullableInt($filters['supplier_id'] ?? null),
            sourceProjectId: self::nullableInt($filters['source_project_id'] ?? null),
            sourceSiteId: self::nullableInt($filters['source_site_id'] ?? null),
            sourceStoreId: self::nullableInt($filters['source_store_id'] ?? null),
            destinationProjectId: self::nullableInt($filters['destination_project_id'] ?? null),
            destinationSiteId: self::nullableInt($filters['destination_site_id'] ?? null),
            destinationStoreId: self::nullableInt($filters['destination_store_id'] ?? null),
            status: self::nullableString($filters['status'] ?? null),
            adjustmentType: self::nullableString($filters['adjustment_type'] ?? null),
            movementType: self::nullableString($filters['movement_type'] ?? null),
            dateFrom: self::nullableString($filters['date_from'] ?? null),
            dateTo: self::nullableString($filters['date_to'] ?? null),
            stockDate: self::nullableString($filters['stock_date'] ?? null),
            valuationDate: self::nullableString($filters['valuation_date'] ?? null),
        );
    }

    public function toArray(): array
    {
        return [
            'project_id' => $this->projectId,
            'site_id' => $this->siteId,
            'store_id' => $this->storeId,
            'material_category_id' => $this->materialCategoryId,
            'material_id' => $this->materialId,
            'supplier_id' => $this->supplierId,
            'source_project_id' => $this->sourceProjectId,
            'source_site_id' => $this->sourceSiteId,
            'source_store_id' => $this->sourceStoreId,
            'destination_project_id' => $this->destinationProjectId,
            'destination_site_id' => $this->destinationSiteId,
            'destination_store_id' => $this->destinationStoreId,
            'status' => $this->status,
            'adjustment_type' => $this->adjustmentType,
            'movement_type' => $this->movementType,
            'date_from' => $this->dateFrom,
            'date_to' => $this->dateTo,
            'stock_date' => $this->stockDate,
            'valuation_date' => $this->valuationDate,
        ];
    }

    private static function nullableInt(mixed $value): ?int
    {
        return filled($value) ? (int) $value : null;
    }

    private static function nullableString(mixed $value): ?string
    {
        if (! is_scalar($value)) {
            return null;
        }

        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }
}
