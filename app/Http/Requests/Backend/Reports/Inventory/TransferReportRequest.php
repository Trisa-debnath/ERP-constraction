<?php

namespace App\Http\Requests\Backend\Reports\Inventory;

use App\Enums\MaterialTransferStatus;
use Illuminate\Validation\Rule;

class TransferReportRequest extends BaseInventoryMaterialReportRequest
{
    protected function reportRules(): array
    {
        return [
            'status' => ['nullable', Rule::in(MaterialTransferStatus::values())],
        ];
    }
}
