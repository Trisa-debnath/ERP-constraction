<?php

namespace App\Modules\Common\Documents;

use App\Models\ApprovalRequest;
use App\Models\EquipmentMaintenanceRecord;
use App\Models\EquipmentMovement;
use App\Models\InventoryTransaction;
use App\Models\LabourWeeklyPayroll;
use App\Models\MaterialIssueReceipt;
use App\Models\MaterialIssueRequest;
use App\Models\MaterialIssueReturn;
use App\Models\Occupant;
use App\Models\ProgressReport;
use App\Models\PurchaseReceipt;
use App\Models\PurchaseReorderRequest;
use App\Models\PurchaseReturn;
use App\Models\StockAdjustment;
use App\Models\SubcontractorContract;
use App\Models\SubcontractorPaymentCertificate;
use Carbon\CarbonInterface;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DocumentNumberService
{
    public function next(
        string $type,
        ?string $scope = null,
        ?CarbonInterface $date = null,
        ?string $prefix = null,
        ?int $padding = null,
        ?string $periodFormat = null,
    ): string {
        $resolvedDate = $date ?? now();
        $resolvedPrefix = $prefix ?: Str::upper(Str::slug($type, ''));
        $resolvedScope = $this->normalizeScope($type, $scope);
        $resolvedPadding = $padding ?? (int) config('construction.documents.padding', 5);
        $resolvedPeriodFormat = $periodFormat ?? (string) config('construction.documents.period_format', 'Ym');
        $period = $this->resolvePeriod($type, $resolvedDate, $resolvedPeriodFormat);

        $sequence = null;

        for ($attempt = 0; $attempt < 3; $attempt++) {
            try {
                $sequence = DB::transaction(function () use ($type, $resolvedScope, $period, $resolvedPrefix) {
                    $sequence = DocumentSequence::query()
                        ->where('type', $type)
                        ->where('scope', $resolvedScope)
                        ->where('period', $period)
                        ->lockForUpdate()
                        ->first();

                    if ($sequence === null) {
                        $sequence = new DocumentSequence([
                            'type' => $type,
                            'scope' => $resolvedScope,
                            'period' => $period,
                            'prefix' => $resolvedPrefix,
                            'number' => 0,
                        ]);
                    }

                    $sequence->prefix = $resolvedPrefix;
                    $sequence->number = max(
                        (int) $sequence->number,
                        $this->existingMaxNumber($type, $resolvedScope, $period, $resolvedPrefix)
                    ) + 1;
                    $sequence->save();

                    return $sequence;
                });

                break;
            } catch (QueryException $exception) {
                if (! $this->isDuplicateSequenceCreation($exception) || $attempt === 2) {
                    throw $exception;
                }
            }
        }

        if ($type === 'equipment_movement') {
            return sprintf(
                '%s-%s',
                $sequence->prefix,
                str_pad((string) $sequence->number, $resolvedPadding, '0', STR_PAD_LEFT),
            );
        }

        return sprintf(
            '%s-%s-%s',
            $sequence->prefix,
            $sequence->period,
            str_pad((string) $sequence->number, $resolvedPadding, '0', STR_PAD_LEFT),
        );
    }

    private function isDuplicateSequenceCreation(QueryException $exception): bool
    {
        $sqlState = $exception->errorInfo[0] ?? null;
        $driverCode = $exception->errorInfo[1] ?? null;

        return $sqlState === '23000' && (int) $driverCode === 1062;
    }

    private function normalizeScope(string $type, ?string $scope): string
    {
        return match ($type) {
            // These numbers are globally unique in their tables, so they must
            // share a single sequence regardless of site scope.
            'equipment_movement', 'equipment_maintenance' => '',
            default => $scope ?? '',
        };
    }

    private function resolvePeriod(string $type, CarbonInterface $date, string $periodFormat): string
    {
        return match ($type) {
            'equipment_movement' => 'global',
            default => $date->format($periodFormat),
        };
    }

    private function existingMaxNumber(string $type, string $scope, string $period, string $prefix): int
    {
        $likePattern = $prefix.'-'.$period.'-%';

        return match ($type) {
            'equipment_movement' => (int) EquipmentMovement::query()
                ->where('movement_number', 'like', $prefix.'-%')
                ->pluck('movement_number')
                ->map(fn (string $movementNumber): int => (int) Str::afterLast($movementNumber, '-'))
                ->max(),
            'equipment_maintenance' => (int) EquipmentMaintenanceRecord::query()
                ->where('maintenance_number', 'like', $likePattern)
                ->pluck('maintenance_number')
                ->map(fn (string $n): int => (int) Str::afterLast($n, '-'))
                ->max(),
            'approval_request' => (int) ApprovalRequest::query()
                ->where('request_number', 'like', $likePattern)
                ->pluck('request_number')
                ->map(fn (string $n): int => (int) Str::afterLast($n, '-'))
                ->max(),
            'subcontractor_contract' => (int) SubcontractorContract::query()
                ->where('contract_number', 'like', $likePattern)
                ->pluck('contract_number')
                ->map(fn (string $n): int => (int) Str::afterLast($n, '-'))
                ->max(),
            'subcontractor_certificate' => (int) SubcontractorPaymentCertificate::query()
                ->where('certificate_number', 'like', $likePattern)
                ->pluck('certificate_number')
                ->map(fn (string $n): int => (int) Str::afterLast($n, '-'))
                ->max(),
            'material_issue' => (int) MaterialIssueRequest::query()
                ->where('issue_request_number', 'like', $likePattern)
                ->pluck('issue_request_number')
                ->map(fn (string $n): int => (int) Str::afterLast($n, '-'))
                ->max(),
            'material_issue_confirmation' => (int) MaterialIssueRequest::query()
                ->where('confirmation_receipt_number', 'like', $likePattern)
                ->pluck('confirmation_receipt_number')
                ->map(fn (string $n): int => (int) Str::afterLast($n, '-'))
                ->max(),
            'material_issue_receipt' => (int) MaterialIssueReceipt::query()
                ->where('receipt_number', 'like', $likePattern)
                ->pluck('receipt_number')
                ->map(fn (string $n): int => (int) Str::afterLast($n, '-'))
                ->max(),
            'material_issue_return' => (int) MaterialIssueReturn::query()
                ->where('return_number', 'like', $likePattern)
                ->pluck('return_number')
                ->map(fn (string $n): int => (int) Str::afterLast($n, '-'))
                ->max(),
            'occupant' => (int) Occupant::query()
                ->where('occupant_code', 'like', $likePattern)
                ->pluck('occupant_code')
                ->map(fn (string $n): int => (int) Str::afterLast($n, '-'))
                ->max(),
            'labour_payroll' => (int) LabourWeeklyPayroll::query()
                ->where('payroll_number', 'like', $likePattern)
                ->pluck('payroll_number')
                ->map(fn (string $n): int => (int) Str::afterLast($n, '-'))
                ->max(),
            'purchase_return' => (int) PurchaseReturn::query()
                ->where('return_number', 'like', $likePattern)
                ->pluck('return_number')
                ->map(fn (string $n): int => (int) Str::afterLast($n, '-'))
                ->max(),
            'purchase_reorder' => (int) PurchaseReorderRequest::query()
                ->where('reorder_number', 'like', $likePattern)
                ->pluck('reorder_number')
                ->map(fn (string $n): int => (int) Str::afterLast($n, '-'))
                ->max(),
            'purchase_receipt' => (int) PurchaseReceipt::query()
                ->where('receipt_number', 'like', $likePattern)
                ->pluck('receipt_number')
                ->map(fn (string $n): int => (int) Str::afterLast($n, '-'))
                ->max(),
            'progress_report_daily', 'progress_report_weekly', 'progress_report_monthly' => (int) ProgressReport::query()
                ->where('report_number', 'like', $likePattern)
                ->pluck('report_number')
                ->map(fn (string $n): int => (int) Str::afterLast($n, '-'))
                ->max(),
            'inventory_transaction' => (int) InventoryTransaction::query()
                ->where('transaction_number', 'like', $likePattern)
                ->pluck('transaction_number')
                ->map(fn (string $n): int => (int) Str::afterLast($n, '-'))
                ->max(),
            'stock_adjustment' => (int) StockAdjustment::query()
                ->where('adjustment_number', 'like', $likePattern)
                ->pluck('adjustment_number')
                ->map(fn (string $n): int => (int) Str::afterLast($n, '-'))
                ->max(),
            default => 0,
        };
    }
}
