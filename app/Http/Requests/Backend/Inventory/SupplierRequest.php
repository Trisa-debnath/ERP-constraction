<?php

namespace App\Http\Requests\Backend\Inventory;

use App\Enums\RecordStatus;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class SupplierRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $supplierId = $this->route('supplier')?->id;

        return [
            'supplier_code' => ['required', 'string', 'max:80', Rule::unique('suppliers', 'supplier_code')->ignore($supplierId)],
            'supplier_name' => ['required', 'string', 'max:220'],
            'contact_person' => ['nullable', 'string', 'max:180'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:180'],
            'address' => ['nullable', 'string'],
            'tax_number' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(RecordStatus::values())],
        ];
    }
}
