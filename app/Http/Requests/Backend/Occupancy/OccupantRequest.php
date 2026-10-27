<?php

namespace App\Http\Requests\Backend\Occupancy;

use App\Enums\OccupantType;
use App\Enums\RecordStatus;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class OccupantRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $occupantId = $this->route('occupant')?->id;

        return [
            'occupant_name' => ['required', 'string', 'max:180'],
            'identity_number' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:180'],
            'contact_number' => ['nullable', 'string', 'max:50'],
            'type' => ['required', Rule::in(OccupantType::values())],
            'company_name' => ['nullable', 'string', 'max:220'],
            'address' => ['nullable', 'string'],
            'emergency_contact_name' => ['nullable', 'string', 'max:180'],
            'emergency_contact_number' => ['nullable', 'string', 'max:50'],
            'linked_employee_id' => ['nullable', 'exists:employees,id', Rule::unique('occupants', 'linked_employee_id')->ignore($occupantId)],
            'linked_supplier_id' => ['nullable', 'exists:suppliers,id'],
            'status' => ['required', Rule::in(RecordStatus::values())],
        ];
    }
}
