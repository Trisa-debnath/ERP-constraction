<?php

namespace App\Http\Requests\Backend\Labour;

use App\Enums\LabourSkillType;
use App\Enums\RecordStatus;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class LabourRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $labourerId = $this->route('labourer')?->id;

        return [
            'labour_code' => ['required', 'string', 'max:80', Rule::unique('labourers', 'labour_code')->ignore($labourerId)],
            'name' => ['required', 'string', 'max:180'],
            'id_no' => ['nullable', 'string', 'max:80'],
            'kra_pin' => ['nullable', 'string', 'max:60'],
            'profession' => ['nullable', 'string', 'max:120'],
            'skill_type' => ['required', Rule::in(LabourSkillType::values())],
            'phone' => ['nullable', 'string', 'max:50'],
            'daily_rate' => ['required', 'numeric', 'min:0'],
            'assigned_site_id' => ['nullable', 'integer', Rule::exists('sites', 'id')],
            'status' => ['required', Rule::in(RecordStatus::values())],
        ];
    }
}
