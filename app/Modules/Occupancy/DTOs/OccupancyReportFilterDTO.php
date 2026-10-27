<?php

namespace App\Modules\Occupancy\DTOs;

class OccupancyReportFilterDTO
{
    public function __construct(
        public readonly ?int $siteId = null,
        public readonly ?string $occupantType = null,
        public readonly ?string $occupantStatus = null,
        public readonly ?string $allocationStatus = null,
        public readonly ?string $dateFrom = null,
        public readonly ?string $dateTo = null,
        public readonly ?string $releasedFrom = null,
        public readonly ?string $releasedTo = null,
        public readonly ?string $search = null,
    ) {}

    public static function fromArray(array $filters): self
    {
        return new self(
            siteId: self::nullableInt($filters['site_id'] ?? null),
            occupantType: self::nullableString($filters['occupant_type'] ?? $filters['type'] ?? null),
            occupantStatus: self::nullableString($filters['occupant_status'] ?? null),
            allocationStatus: self::nullableString($filters['allocation_status'] ?? null),
            dateFrom: self::nullableString($filters['date_from'] ?? null),
            dateTo: self::nullableString($filters['date_to'] ?? null),
            releasedFrom: self::nullableString($filters['released_from'] ?? null),
            releasedTo: self::nullableString($filters['released_to'] ?? null),
            search: self::nullableString($filters['search'] ?? null),
        );
    }

    public function toArray(): array
    {
        return [
            'site_id' => $this->siteId,
            'occupant_type' => $this->occupantType,
            'occupant_status' => $this->occupantStatus,
            'allocation_status' => $this->allocationStatus,
            'date_from' => $this->dateFrom,
            'date_to' => $this->dateTo,
            'released_from' => $this->releasedFrom,
            'released_to' => $this->releasedTo,
            'search' => $this->search,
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
