<?php

namespace App\Http\Requests\Backend\Purchasing;

use App\Http\Requests\BaseFormRequest;

class PurchaseReturnRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'purchase_receipt_id' => ['required', 'integer', 'exists:purchase_receipts,id'],
            'remarks' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.purchase_receipt_item_id' => ['required', 'integer', 'exists:purchase_receipt_items,id'],
            'items.*.quantity_returned' => ['required', 'numeric', 'min:0.001'],
            'items.*.remarks' => ['nullable', 'string'],
        ];
    }
}
