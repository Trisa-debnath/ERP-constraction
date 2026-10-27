<?php

namespace App\Modules\Subcontractors\Services;

use App\Enums\PaymentCertificateStatus;
use App\Models\SubcontractorContract;
use App\Models\SubcontractorPaymentCertificate;
use App\Models\SubcontractorRetentionLedger;
use App\Models\User;
use App\Modules\Common\Documents\DocumentNumberService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentCertificateService
{
    public function __construct(
        private readonly DocumentNumberService $documentNumberService,
    ) {}

    /**
     * Compute the Interim Payment Certificate breakdown for a contract.
     *
     * gross (this period) = (work% × contract value) − previous work value − retention − advance recovery
     * net = gross − withholding (3%); VAT recorded separately.
     */
    public function compute(SubcontractorContract $contract, float $workDonePercent, float $advanceRecovery, ?SubcontractorPaymentCertificate $ignore = null): array
    {
        $contractValue = (float) $contract->contract_value;
        $retentionPercent = (float) $contract->retention_percent;
        $withholdingPercent = (float) $contract->withholding_percent;
        $vatPercent = $contract->subcontractor?->is_vat_registered
            ? (float) config('construction.tax.vat_rate', 16)
            : 0.0;

        $priorCertificates = $contract->paymentCertificates()
            ->when($ignore, fn ($query) => $query->whereKeyNot($ignore->getKey()))
            ->whereNotIn('status', [PaymentCertificateStatus::Cancelled->value, PaymentCertificateStatus::Rejected->value])
            ->get();

        $previousPercent = (float) $priorCertificates->max('work_done_percent');
        $previousPayments = (float) $priorCertificates->sum('net_payable');

        $cumulativeWorkValue = round($workDonePercent / 100 * $contractValue, 2);
        $previousWorkValue = round($previousPercent / 100 * $contractValue, 2);
        $grossWorkValue = round($cumulativeWorkValue - $previousWorkValue, 2);

        $retentionAmount = round($retentionPercent / 100 * $grossWorkValue, 2);
        $advanceRecovery = round($advanceRecovery, 2);

        $amountBeforeTax = round($grossWorkValue - $retentionAmount - $advanceRecovery, 2);
        $withholdingAmount = round($withholdingPercent / 100 * $amountBeforeTax, 2);
        $vatAmount = round($vatPercent / 100 * $amountBeforeTax, 2);
        $netPayable = round($amountBeforeTax - $withholdingAmount, 2);

        return [
            'work_done_percent' => $workDonePercent,
            'previous_percent' => $previousPercent,
            'gross_work_value' => $grossWorkValue,
            'retention_percent' => $retentionPercent,
            'retention_amount' => $retentionAmount,
            'advance_recovery' => $advanceRecovery,
            'previous_payments' => $previousPayments,
            'amount_before_tax' => $amountBeforeTax,
            'withholding_percent' => $withholdingPercent,
            'withholding_amount' => $withholdingAmount,
            'vat_percent' => $vatPercent,
            'vat_amount' => $vatAmount,
            'net_payable' => $netPayable,
        ];
    }

    public function outstandingAdvance(SubcontractorContract $contract, ?SubcontractorPaymentCertificate $ignore = null): float
    {
        $totalAdvance = (float) $contract->advance_amount + (float) $contract->advances()->sum('amount');

        $recovered = (float) $contract->paymentCertificates()
            ->when($ignore, fn ($query) => $query->whereKeyNot($ignore->getKey()))
            ->whereNotIn('status', [PaymentCertificateStatus::Cancelled->value, PaymentCertificateStatus::Rejected->value])
            ->sum('advance_recovery');

        return round($totalAdvance - $recovered, 2);
    }

    public function create(SubcontractorContract $contract, array $data, User $actor): SubcontractorPaymentCertificate
    {
        return DB::transaction(function () use ($contract, $data, $actor) {
            $this->assertAdvanceRecovery($contract, (float) ($data['advance_recovery'] ?? 0));

            $computed = $this->compute($contract, (float) $data['work_done_percent'], (float) ($data['advance_recovery'] ?? 0));

            $certificate = new SubcontractorPaymentCertificate($computed);
            $certificate->fill([
                'certificate_number' => $this->documentNumberService->next('subcontractor_certificate', scope: (string) $contract->id, prefix: 'SPC'),
                'contract_id' => $contract->id,
                'subcontractor_id' => $contract->subcontractor_id,
                'site_id' => $contract->site_id,
                'period_from' => $data['period_from'] ?? null,
                'period_to' => $data['period_to'] ?? null,
                'status' => PaymentCertificateStatus::Draft->value,
                'remarks' => $data['remarks'] ?? null,
                'created_by' => $actor->id,
                'updated_by' => $actor->id,
            ]);
            $certificate->save();

            return $certificate;
        });
    }

    public function update(SubcontractorPaymentCertificate $certificate, array $data, User $actor): SubcontractorPaymentCertificate
    {
        $this->assertEditable($certificate);

        return DB::transaction(function () use ($certificate, $data, $actor) {
            $contract = $certificate->contract;
            $this->assertAdvanceRecovery($contract, (float) ($data['advance_recovery'] ?? 0), $certificate);

            $computed = $this->compute($contract, (float) $data['work_done_percent'], (float) ($data['advance_recovery'] ?? 0), $certificate);

            $certificate->fill($computed);
            $certificate->fill([
                'period_from' => $data['period_from'] ?? null,
                'period_to' => $data['period_to'] ?? null,
                'remarks' => $data['remarks'] ?? null,
                'updated_by' => $actor->id,
            ]);
            $certificate->save();

            return $certificate->fresh();
        });
    }

    public function submit(SubcontractorPaymentCertificate $certificate): SubcontractorPaymentCertificate
    {
        $this->assertStatus($certificate, [PaymentCertificateStatus::Draft]);
        $certificate->update([
            'status' => PaymentCertificateStatus::Submitted->value,
            'submitted_at' => now(),
        ]);

        return $certificate->fresh();
    }

    public function approve(SubcontractorPaymentCertificate $certificate, User $actor): SubcontractorPaymentCertificate
    {
        $this->assertStatus($certificate, [PaymentCertificateStatus::Submitted]);

        return DB::transaction(function () use ($certificate, $actor) {
            $certificate->update([
                'status' => PaymentCertificateStatus::Approved->value,
                'approved_by' => $actor->id,
                'approved_at' => now(),
            ]);

            if ((float) $certificate->retention_amount > 0) {
                SubcontractorRetentionLedger::create([
                    'contract_id' => $certificate->contract_id,
                    'certificate_id' => $certificate->id,
                    'amount' => $certificate->retention_amount,
                    'type' => 'held',
                    'status' => 'held',
                    'release_due_date' => $certificate->contract?->retention_release_date,
                    'created_by' => $actor->id,
                ]);
            }

            return $certificate->fresh();
        });
    }

    public function reject(SubcontractorPaymentCertificate $certificate): SubcontractorPaymentCertificate
    {
        $this->assertStatus($certificate, [PaymentCertificateStatus::Submitted]);
        $certificate->update(['status' => PaymentCertificateStatus::Rejected->value]);

        return $certificate->fresh();
    }

    public function markPaid(SubcontractorPaymentCertificate $certificate): SubcontractorPaymentCertificate
    {
        $this->assertStatus($certificate, [PaymentCertificateStatus::Approved]);
        $certificate->update([
            'status' => PaymentCertificateStatus::Paid->value,
            'paid_at' => now(),
        ]);

        return $certificate->fresh();
    }

    private function assertAdvanceRecovery(SubcontractorContract $contract, float $advanceRecovery, ?SubcontractorPaymentCertificate $ignore = null): void
    {
        if ($advanceRecovery < 0) {
            throw ValidationException::withMessages(['advance_recovery' => __('Advance recovery cannot be negative.')]);
        }

        $outstanding = $this->outstandingAdvance($contract, $ignore);

        if ($advanceRecovery > $outstanding + 0.001) {
            throw ValidationException::withMessages([
                'advance_recovery' => __('Advance recovery cannot exceed the outstanding advance of :amount.', ['amount' => number_format($outstanding, 2)]),
            ]);
        }
    }

    private function assertEditable(SubcontractorPaymentCertificate $certificate): void
    {
        $this->assertStatus($certificate, [PaymentCertificateStatus::Draft, PaymentCertificateStatus::Rejected]);
    }

    /**
     * @param  array<int, PaymentCertificateStatus>  $allowed
     */
    private function assertStatus(SubcontractorPaymentCertificate $certificate, array $allowed): void
    {
        $allowedValues = array_map(fn (PaymentCertificateStatus $status) => $status->value, $allowed);
        $current = $certificate->status instanceof PaymentCertificateStatus ? $certificate->status->value : $certificate->status;

        if (! in_array($current, $allowedValues, true)) {
            throw ValidationException::withMessages([
                'status' => __('This action is not allowed for a :status certificate.', ['status' => $current]),
            ]);
        }
    }
}
