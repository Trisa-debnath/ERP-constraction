<?php

namespace App\Http\Requests\Backend\JuraSurgePriceSlotsPivot;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;

class UpdateJuraSurgePriceSlotsPivotRequest extends BaseFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
      public function rules(): array
    {
        return [
            'jura_surge_fee_id' => ['sometimes', 'exists:jura_surge_fee_configurations,id'],
            'jura_specific_time_slot_id' => ['sometimes', 'exists:jura_specific_time_slots,id'],
        ];
    }
    /**
     * Attributes
     */
    public function attributes(): array
    {
        return [
            'jura_surge_fee_id' => 'Jura Surge Fee Id',
            'jura_specific_time_slot_id' => 'Jura Specfic Time slot Id '
        ];
    }
    /**
     *
     * validation message
     * @return array{jura_specific_time_slot_id.exists: string, jura_surge_fee_id.exists: string}
     */
    public function messages(): array
    {
        return [
            'jura_surge_fee_id.exists' => 'This Jura Surge fee does not exists',
            'jura_specific_time_slot_id.exists' => 'This jura specific time slot does not exists'

        ];
    }
}
