<?php

namespace App\Http\Requests\Backend\Reports;

use App\Enums\InventoryTransactionType;
use App\Enums\MaterialTransferStatus;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class InventoryReportRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_id' => ['nullable', 'integer', 'exists:sites,id'],
            'store_id' => ['nullable', 'integer', 'exists:site_stores,id'],
            'material_id' => ['nullable', 'integer', 'exists:materials,id'],
            'transaction_type' => ['nullable', Rule::in(InventoryTransactionType::values())],
            'transfer_status' => ['nullable', Rule::in(MaterialTransferStatus::values())],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ];
    }
}
