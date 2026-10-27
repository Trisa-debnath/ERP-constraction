<?php

namespace App\Modules\Reporting\DTOs;

class MaterialReportExportDTO
{
    public function __construct(
        public readonly string $title,
        public readonly array $summary,
        public readonly array $headings,
        public readonly array $rows,
        public readonly int $rowCount,
    ) {}
}
