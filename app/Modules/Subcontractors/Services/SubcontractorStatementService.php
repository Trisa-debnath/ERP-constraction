<?php

namespace App\Modules\Subcontractors\Services;

use App\Enums\PaymentCertificateStatus;
use App\Models\SubcontractorContract;

class SubcontractorStatementService
{
    private const EXCLUDED = [PaymentCertificateStatus::Cancelled->value, PaymentCertificateStatus::Rejected->value];

    /**
     * Build a financial statement for a single contract.
     *
     * @return array<string, float>
     */
    public function forContract(SubcontractorContract $contract): array
    {
        $certificates = $contract->paymentCertificates()->whereNotIn('status', self::EXCLUDED)->get();

        $totalCertified = (float) $certificates->sum('gross_work_value');
        $totalNet = (float) $certificates->sum('net_payable');
        $totalPaid = (float) $certificates->where('status', PaymentCertificateStatus::Paid->value)->sum('net_payable');
        $totalWithheld = (float) $certificates->sum('withholding_amount');
        $totalVat = (float) $certificates->sum('vat_amount');
        $advanceRecovered = (float) $certificates->sum('advance_recovery');

        $retentionHeld = (float) $contract->retentionLedger()->where('status', 'held')->sum('amount');
        $retentionReleased = (float) $contract->retentionLedger()->where('status', 'released')->sum('amount');

        $advanceTotal = (float) $contract->advance_amount + (float) $contract->advances()->sum('amount');

        return [
            'contract_value' => (float) $contract->contract_value,
            'total_certified' => round($totalCertified, 2),
            'total_net' => round($totalNet, 2),
            'total_paid' => round($totalPaid, 2),
            'outstanding' => round($totalNet - $totalPaid, 2),
            'retention_held' => round($retentionHeld, 2),
            'retention_released' => round($retentionReleased, 2),
            'total_withheld' => round($totalWithheld, 2),
            'total_vat' => round($totalVat, 2),
            'advance_total' => round($advanceTotal, 2),
            'advance_recovered' => round($advanceRecovered, 2),
            'advance_outstanding' => round($advanceTotal - $advanceRecovered, 2),
        ];
    }
}
