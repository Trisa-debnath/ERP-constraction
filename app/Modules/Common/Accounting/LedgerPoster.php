<?php

namespace App\Modules\Common\Accounting;

/**
 * Default ledger poster. No-op until an external accounting integration
 * (QuickBooks, Xero, Sage, ...) is wired up. Domain services can safely call
 * post() now; swapping in a real adapter later requires no domain changes.
 */
class LedgerPoster
{
    public function post(PostsToLedger $record): void
    {
        // Intentionally a no-op. A future accounting adapter will implement
        // this (e.g. push $record->toLedgerEntry() to the QuickBooks API).
    }
}
