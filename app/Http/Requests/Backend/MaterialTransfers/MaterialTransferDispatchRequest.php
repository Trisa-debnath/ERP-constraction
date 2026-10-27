<?php

namespace App\Http\Requests\Backend\MaterialTransfers;

use App\Http\Requests\BaseFormRequest;

class MaterialTransferDispatchRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'action_token' => ['nullable', 'string', 'max:120'],
            'remarks' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.material_transfer_item_id' => ['nullable', 'integer', 'exists:material_transfer_items,id'],
            'items.*.quantity_dispatched' => ['nullable', 'numeric', 'min:0'],
            'items.*.remarks' => ['nullable', 'string'],
        ];
    }
}
