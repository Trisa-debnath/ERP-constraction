<?php

use App\Modules\Common\Values\Money;
use App\Modules\Common\Values\Quantity;

return [
    'storage' => [
        'private_disk' => env('PRIVATE_FILESYSTEM_DISK', 'private'),
    ],

    'documents' => [
        'period_format' => env('DOCUMENT_NUMBER_PERIOD_FORMAT', 'Ym'),
        'padding' => (int) env('DOCUMENT_NUMBER_PADDING', 5),
    ],

    'conventions' => [
        'money' => [
            'precision' => 18,
            'scale' => Money::SCALE,
        ],
        'quantity' => [
            'precision' => 18,
            'scale' => Quantity::SCALE,
        ],
    ],

    // Business defaults for the new Subcontractor / Labour / Tax scope.
    'tax' => [
        'vat_rate' => (float) env('VAT_RATE', 16),
    ],

    'subcontractor' => [
        'retention_percent' => (float) env('SUBCONTRACTOR_RETENTION_PERCENT', 10),
        'withholding_percent' => (float) env('SUBCONTRACTOR_WITHHOLDING_PERCENT', 3),
        'retention_release_days' => (int) env('SUBCONTRACTOR_RETENTION_RELEASE_DAYS', 90),
    ],

    'labour' => [
        // Casual labour weekly cycle runs Saturday -> Friday.
        'week_start' => env('LABOUR_WEEK_START', 'saturday'),
    ],
];
