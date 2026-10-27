<?php

namespace App\Http\Requests\Backend\Reports\Inventory;

class MaterialLedgerReportRequest extends BaseInventoryMaterialReportRequest
{
    protected function reportRules(): array
    {
        return [
            'material_id' => ['nullable', 'integer', 'exists:materials,id'],
        ];
    }
}
