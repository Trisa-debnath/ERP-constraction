<?php

namespace App\Modules\Subcontractors\Services;

use App\Models\SubcontractorRetentionLedger;
use Illuminate\Support\Carbon;

class RetentionService
{
    /**
     * Release all held retention whose release-due date has arrived.
     *
     * @return int number of ledger entries released
     */
    public function releaseDue(?Carbon $asOf = null): int
    {
        $asOf = $asOf ?? now();

        $due = SubcontractorRetentionLedger::query()
            ->where('status', 'held')
            ->whereNotNull('release_due_date')
            ->whereDate('release_due_date', '<=', $asOf->toDateString())
            ->get();

        foreach ($due as $entry) {
            $entry->update([
                'status' => 'released',
                'type' => 'released',
                'released_at' => $asOf,
            ]);
        }

        return $due->count();
    }
}
