<?php

namespace App\Http\Requests\Backend\Reports\Inventory;

use App\Enums\ApprovalDecision;
use App\Enums\MaterialIssueStatus;
use App\Enums\MaterialTransferStatus;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

abstract class BaseInventoryMaterialReportRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return array_merge($this->baseRules(), $this->reportRules());
    }

    protected function reportRules(): array
    {
        return [];
    }

    protected function baseRules(): array
    {
        return [
            'project_id' => ['nullable', 'integer', 'exists:projects,id'],
            'site_id' => ['nullable', 'integer', 'exists:sites,id'],
            'store_id' => ['nullable', 'integer', 'exists:site_stores,id'],
            'material_category_id' => ['nullable', 'integer', 'exists:material_categories,id'],
            'material_id' => ['nullable', 'integer', 'exists:materials,id'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'source_project_id' => ['nullable', 'integer', 'exists:projects,id'],
            'source_site_id' => ['nullable', 'integer', 'exists:sites,id'],
            'source_store_id' => ['nullable', 'integer', 'exists:site_stores,id'],
            'destination_project_id' => ['nullable', 'integer', 'exists:projects,id'],
            'destination_site_id' => ['nullable', 'integer', 'exists:sites,id'],
            'destination_store_id' => ['nullable', 'integer', 'exists:site_stores,id'],
            'status' => ['nullable', 'string'],
            'adjustment_type' => ['nullable', Rule::in(['positive', 'negative'])],
            'movement_type' => ['nullable', Rule::in(['receipt', 'issue', 'return', 'transfer_in', 'transfer_out', 'adjustment', 'wastage'])],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'stock_date' => ['nullable', 'date'],
            'valuation_date' => ['nullable', 'date'],
        ];
    }

    protected function commonStatusRules(): array
    {
        return array_merge(
            ApprovalDecision::values(),
            MaterialIssueStatus::values(),
            MaterialTransferStatus::values(),
            ['pending', 'approved']
        );
    }
}
