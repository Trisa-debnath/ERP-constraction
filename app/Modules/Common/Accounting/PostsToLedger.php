<?php

namespace App\Modules\Common\Accounting;

/**
 * Marks a domain record (e.g. a subcontractor payment certificate or a labour
 * weekly payroll) as something that can be posted to an external accounting
 * ledger such as QuickBooks / Xero in the future.
 *
 * Today the default LedgerPoster is a no-op. When an accounting integration is
 * added later, only a new adapter needs to consume toLedgerEntry() — the domain
 * modules stay untouched.
 */
interface PostsToLedger
{
    /**
     * A normalized, provider-agnostic representation of this record for the
     * accounting ledger.
     *
     * @return array{
     *     type: string,
     *     reference: string,
     *     date: string,
     *     lines: array<int, array{account: string, description: string, amount: string}>
     * }
     */
    public function toLedgerEntry(): array;
}
