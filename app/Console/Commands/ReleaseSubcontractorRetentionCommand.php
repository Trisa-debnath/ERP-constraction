<?php

namespace App\Console\Commands;

use App\Modules\Subcontractors\Services\RetentionService;
use Illuminate\Console\Command;

class ReleaseSubcontractorRetentionCommand extends Command
{
    protected $signature = 'subcontractors:release-retention';

    protected $description = 'Release subcontractor retention whose release-due date (contract end + 90 days) has arrived.';

    public function handle(RetentionService $retentionService): int
    {
        $released = $retentionService->releaseDue();

        $this->info("Released {$released} retention ledger entr".($released === 1 ? 'y' : 'ies').'.');

        return self::SUCCESS;
    }
}
