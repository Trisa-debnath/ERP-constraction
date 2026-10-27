<?php

namespace App\Http\Requests\Backend\MaterialTransfers;

use App\Enums\ProjectStatus;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class MaterialTransferDraftRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'source_site_id' => ['required', 'integer', 'exists:sites,id'],
            'source_store_id' => ['required', 'integer', 'exists:site_stores,id'],
            'destination_site_id' => [
                'required',
                'integer',
                'different:source_site_id',
                Rule::exists('sites', 'id')->where(fn ($query) => $query->where('status', ProjectStatus::Active->value)),
            ],
            'destination_store_id' => ['required', 'integer', 'exists:site_stores,id', 'different:source_store_id'],
            'transfer_date' => ['nullable', 'date'],
            'remarks' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.material_id' => ['nullable', 'integer', 'exists:materials,id'],
            'items.*.quantity_requested' => ['nullable', 'numeric', 'gt:0'],
            'items.*.remarks' => ['nullable', 'string'],
        ];
    }
}
