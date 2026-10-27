<?php

namespace App\Http\Requests\Backend\Reports\Inventory;

use App\Enums\ApprovalDecision;
use Illuminate\Validation\Rule;

class AdjustmentReportRequest extends BaseInventoryMaterialReportRequest
{
    protected function reportRules(): array
    {
        return [
            'status' => ['nullable', Rule::in(ApprovalDecision::values())],
        ];
    }
}
