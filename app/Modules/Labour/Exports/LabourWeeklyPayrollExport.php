<?php

namespace App\Modules\Labour\Exports;

use App\Models\LabourWeeklyPayroll;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LabourWeeklyPayrollExport implements FromArray, WithHeadings
{
    public function __construct(private readonly LabourWeeklyPayroll $payroll) {}

    /**
     * Central column definition for the payment-system export.
     *
     * NOTE: This is a sensible default. When the client provides the exact
     * sample CSV their payment system expects, update THIS map only — the
     * headings and row builder both derive from it.
     *
     * @return array<string, string> [row key => column heading]
     */
    public static function columns(): array
    {
        return [
            'labour_code' => 'Labour Code',
            'name' => 'Name',
            'id_no' => 'ID No',
            'kra_pin' => 'KRA PIN',
            'days_present' => 'Days Present',
            'daily_rate' => 'Daily Rate',
            'gross_wage' => 'Gross Wage',
        ];
    }

    public function headings(): array
    {
        return array_values(self::columns());
    }

    public function array(): array
    {
        $keys = array_keys(self::columns());

        $rows = $this->payroll->lines->map(function ($line) use ($keys) {
            $data = [
                'labour_code' => $line->labourer?->labour_code,
                'name' => $line->labourer?->name,
                'id_no' => $line->labourer?->id_no,
                'kra_pin' => $line->labourer?->kra_pin,
                'days_present' => number_format((float) $line->days_present, 2, '.', ''),
                'daily_rate' => number_format((float) $line->daily_rate, 2, '.', ''),
                'gross_wage' => number_format((float) $line->gross_wage, 2, '.', ''),
            ];

            return array_map(fn (string $key) => $data[$key] ?? '', $keys);
        })->all();

        // Trailing total row (label under the second-to-last column, total under the last).
        $totalRow = array_fill(0, count($keys), '');
        $totalRow[count($keys) - 2] = 'TOTAL';
        $totalRow[count($keys) - 1] = number_format((float) $this->payroll->total_amount, 2, '.', '');
        $rows[] = $totalRow;

        return $rows;
    }
}
