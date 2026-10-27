<?php

namespace App\Modules\Reporting\DTOs;

class MaterialReportSummaryDTO
{
    public function __construct(
        public readonly array $cards,
        public readonly array $footerTotals,
    ) {}

    public static function fromArray(array $cards, array $footerTotals): self
    {
        return new self($cards, $footerTotals);
    }
}
