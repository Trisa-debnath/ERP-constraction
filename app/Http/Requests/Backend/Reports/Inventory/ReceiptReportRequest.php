<?php

namespace App\Http\Requests\Backend\Reports\Inventory;

use Illuminate\Validation\Rule;

class ReceiptReportRequest extends BaseInventoryMaterialReportRequest
{
    protected function reportRules(): array
    {
        return [
            'status' => ['nullable', Rule::in(['pending', 'approved'])],
        ];
    }
}
