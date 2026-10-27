<?php

namespace App\Http\Requests\Backend\Inventory;

use App\Http\Requests\BaseFormRequest;

class StockAdjustmentDecisionRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'remarks' => ['nullable', 'string'],
        ];
    }
}
