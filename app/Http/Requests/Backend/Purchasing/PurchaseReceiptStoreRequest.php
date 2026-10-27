<?php

namespace App\Http\Requests\Backend\Purchasing;

use App\Http\Requests\BaseFormRequest;

class PurchaseReceiptStoreRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'purchase_reorder_request_id' => ['required', 'integer', 'exists:purchase_reorder_requests,id'],
            'site_id' => ['required', 'integer', 'exists:sites,id'],
            'store_id' => ['required', 'integer', 'exists:site_stores,id'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'supplier_reference' => ['nullable', 'string', 'max:120'],
            'supplier_invoice_number' => ['nullable', 'string', 'max:120'],
            'idempotency_key' => ['nullable', 'string', 'max:120'],
            'received_date' => ['required', 'date'],
            'remarks' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.purchase_reorder_item_id' => ['nullable', 'integer', 'exists:purchase_reorder_items,id'],
            'items.*.accepted_quantity' => ['nullable', 'numeric', 'min:0'],
            'items.*.rejected_quantity' => ['nullable', 'numeric', 'min:0'],
            'items.*.damaged_quantity' => ['nullable', 'numeric', 'min:0'],
            'items.*.actual_unit_cost' => ['nullable', 'numeric', 'min:0'],
            'items.*.remarks' => ['nullable', 'string'],
        ];
    }
}
