<?php

namespace App\Http\Requests\Backend\Inventory;

use App\Enums\RecordStatus;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class UnitOfMeasureRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $unitId = $this->route('unit')?->id;

        return [
            'name' => ['required', 'string', 'max:80'],
            'symbol' => ['required', 'string', 'max:30', Rule::unique('units_of_measure', 'symbol')->ignore($unitId)],
            'precision_scale' => ['required', 'integer', 'between:0,6'],
            'status' => ['required', Rule::in(RecordStatus::values())],
        ];
    }
}
