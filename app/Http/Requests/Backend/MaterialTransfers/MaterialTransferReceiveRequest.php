<?php

namespace App\Http\Requests\Backend\MaterialTransfers;

use App\Http\Requests\BaseFormRequest;

class MaterialTransferReceiveRequest extends BaseFormRequest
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
            'evidence_files' => ['nullable', 'array'],
            'evidence_files.*' => ['file', 'max:10240'],
            'evidence_folder_id' => ['nullable', 'integer', 'exists:media_folders,id'],
            'evidence_category_id' => ['nullable', 'integer', 'exists:media_categories,id'],
            'evidence_purpose' => ['nullable', 'string', 'max:120'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.material_transfer_item_id' => ['nullable', 'integer', 'exists:material_transfer_items,id'],
            'items.*.quantity_received' => ['nullable', 'numeric', 'min:0'],
            'items.*.quantity_damaged' => ['nullable', 'numeric', 'min:0'],
            'items.*.quantity_missing' => ['nullable', 'numeric', 'min:0'],
            'items.*.remarks' => ['nullable', 'string'],
        ];
    }

}
