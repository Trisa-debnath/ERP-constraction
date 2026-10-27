<?php

namespace App\Modules\Subcontractors\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SubcontractorPaymentExport implements FromArray, WithHeadings
{
    /**
     * @param  Collection<int, \App\Models\SubcontractorPaymentCertificate>  $certificates
     */
    public function __construct(private readonly Collection $certificates) {}

    /**
     * Central column definition for the subcontractor payment-system export.
     *
     * NOTE: Provisional default. When the client shares the exact sample CSV
     * their payment system expects, update THIS map only — headings and rows
     * both derive from it.
     *
     * @return array<string, string> [row key => column heading]
     */
    public static function columns(): array
    {
        return [
            'payee_name' => 'Payee Name',
            'kra_pin' => 'KRA PIN',
            'id_passport_no' => 'ID / Passport No',
            'certificate_number' => 'Certificate No',
            'contract_number' => 'Contract No',
            'period' => 'Period',
            'gross_before_tax' => 'Amount Before Tax',
            'withholding_amount' => 'Withholding (3%)',
            'vat_amount' => 'VAT',
            'net_payable' => 'Net Payable',
        ];
    }

    public function headings(): array
    {
        return array_values(self::columns());
    }

    public function array(): array
    {
        $keys = array_keys(self::columns());

        $rows = $this->certificates->map(function ($cert) use ($keys) {
            $subcontractor = $cert->contract?->subcontractor;

            $data = [
                'payee_name' => $subcontractor?->name,
                'kra_pin' => $subcontractor?->kra_pin,
                'id_passport_no' => $subcontractor?->id_passport_no,
                'certificate_number' => $cert->certificate_number,
                'contract_number' => $cert->contract?->contract_number,
                'period' => (optional($cert->period_from)->format('Y-m-d') ?: '').' - '.(optional($cert->period_to)->format('Y-m-d') ?: ''),
                'gross_before_tax' => number_format((float) $cert->amount_before_tax, 2, '.', ''),
                'withholding_amount' => number_format((float) $cert->withholding_amount, 2, '.', ''),
                'vat_amount' => number_format((float) $cert->vat_amount, 2, '.', ''),
                'net_payable' => number_format((float) $cert->net_payable, 2, '.', ''),
            ];

            return array_map(fn (string $key) => $data[$key] ?? '', $keys);
        })->all();

        // Trailing total row on the net-payable column.
        $totalRow = array_fill(0, count($keys), '');
        $totalRow[count($keys) - 2] = 'TOTAL';
        $totalRow[count($keys) - 1] = number_format((float) $this->certificates->sum('net_payable'), 2, '.', '');
        $rows[] = $totalRow;

        return $rows;
    }
}
