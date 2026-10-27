<?php

namespace App\Http\Requests\Backend\MaterialTransfers;

use App\Http\Requests\BaseFormRequest;

class MaterialTransferRejectRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'remarks' => ['required', 'string'],
        ];
    }
}
