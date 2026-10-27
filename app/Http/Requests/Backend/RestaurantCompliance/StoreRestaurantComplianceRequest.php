<?php

namespace App\Http\Requests\Backend\RestaurantCompliance;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;

class StoreRestaurantComplianceRequest extends BaseFormRequest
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
            'restaurant_id' => ['required', 'exists:restaurants,id'],
            'document_id' => ['nullable', 'exists:media,id'],
            'tax_id_number' => ['required', 'string', 'max:100'],
            'business_license_number' => ['required', 'string', 'max:100'],
        ];
    }

    /**
     * Valdation message
     */
    public function messages(): array
    {
        return [
            'restaurant_id.required' => __('Restaurant Id is Required'),
            'restaurant_id.exists' => __('This Restaurant Id Does not'),
        ];
    }
}
