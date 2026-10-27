<?php

namespace App\Http\Requests\Backend\Reports\Inventory;

use App\Enums\MaterialIssueStatus;
use Illuminate\Validation\Rule;

class IssueReportRequest extends BaseInventoryMaterialReportRequest
{
    protected function reportRules(): array
    {
        return [
            'status' => ['nullable', Rule::in(MaterialIssueStatus::values())],
        ];
    }
}
