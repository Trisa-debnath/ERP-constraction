<?php

namespace App\Modules\Labour\Services;

use App\Enums\PayrollStatus;
use App\Models\LabourAttendance;
use App\Models\LabourWeeklyPayroll;
use App\Models\User;
use App\Modules\Common\Documents\DocumentNumberService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WeeklyPayrollService
{
    public function __construct(
        private readonly DocumentNumberService $documentNumberService,
    ) {}

    /**
     * Resolve the Saturday->Friday week that contains the given date.
     *
     * @return array{0: Carbon, 1: Carbon} [weekStart (Saturday), weekEnd (Friday)]
     */
    public function weekBounds(Carbon $date): array
    {
        $startDay = $this->weekStartDay();
        $weekStart = $date->copy()->startOfWeek($startDay);
        $weekEnd = $weekStart->copy()->addDays(6);

        return [$weekStart, $weekEnd];
    }

    /**
     * Generate (or regenerate) a weekly payroll for a site from recorded attendance.
     */
    public function generate(int $siteId, Carbon $weekStart, Carbon $weekEnd, User $actor): LabourWeeklyPayroll
    {
        return DB::transaction(function () use ($siteId, $weekStart, $weekEnd, $actor) {
            $existing = LabourWeeklyPayroll::query()
                ->where('site_id', $siteId)
                ->whereDate('week_start', $weekStart->toDateString())
                ->first();

            if ($existing && $existing->status === PayrollStatus::Finalized) {
                throw ValidationException::withMessages([
                    'week_start' => __('This week has already been finalized and cannot be regenerated.'),
                ]);
            }

            $rows = LabourAttendance::query()
                ->where('site_id', $siteId)
                ->where('present', true)
                ->whereBetween('work_date', [$weekStart->toDateString(), $weekEnd->toDateString()])
                ->with('labourer')
                ->get()
                ->groupBy('labour_id');

            $payroll = $existing ?: new LabourWeeklyPayroll([
                'payroll_number' => $this->documentNumberService->next('labour_payroll', scope: (string) $siteId, prefix: 'LPR'),
                'site_id' => $siteId,
                'week_start' => $weekStart->toDateString(),
                'week_end' => $weekEnd->toDateString(),
            ]);
            $payroll->fill([
                'status' => PayrollStatus::Generated->value,
                'generated_by' => $actor->id,
            ])->save();

            $payroll->lines()->delete();

            $total = 0.0;

            foreach ($rows as $labourId => $attendances) {
                $labourer = $attendances->first()->labourer;
                $daysPresent = round((float) $attendances->sum('day_value'), 2);
                $dailyRate = (float) ($labourer?->daily_rate ?? 0);
                $grossWage = round($daysPresent * $dailyRate, 2);
                $total += $grossWage;

                $payroll->lines()->create([
                    'labour_id' => $labourId,
                    'days_present' => $daysPresent,
                    'daily_rate' => $dailyRate,
                    'gross_wage' => $grossWage,
                ]);
            }

            $payroll->update(['total_amount' => round($total, 2)]);

            return $payroll->fresh('lines');
        });
    }

    public function finalize(LabourWeeklyPayroll $payroll): LabourWeeklyPayroll
    {
        if ($payroll->status === PayrollStatus::Finalized) {
            throw ValidationException::withMessages(['status' => __('Payroll is already finalized.')]);
        }

        $payroll->update([
            'status' => PayrollStatus::Finalized->value,
            'finalized_at' => now(),
        ]);

        return $payroll->fresh('lines');
    }

    private function weekStartDay(): int
    {
        $configured = strtoupper((string) config('construction.labour.week_start', 'saturday'));

        return match ($configured) {
            'SUNDAY' => Carbon::SUNDAY,
            'MONDAY' => Carbon::MONDAY,
            'TUESDAY' => Carbon::TUESDAY,
            'WEDNESDAY' => Carbon::WEDNESDAY,
            'THURSDAY' => Carbon::THURSDAY,
            'FRIDAY' => Carbon::FRIDAY,
            default => Carbon::SATURDAY,
        };
    }
}
