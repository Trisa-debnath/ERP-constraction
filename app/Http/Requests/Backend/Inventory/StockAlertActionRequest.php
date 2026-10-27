<?php

namespace App\Http\Requests\Backend\Inventory;

use App\Http\Requests\BaseFormRequest;

class StockAlertActionRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'resolution_notes' => ['nullable', 'string'],
        ];
    }
}
