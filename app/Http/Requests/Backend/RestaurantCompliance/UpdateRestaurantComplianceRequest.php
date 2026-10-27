<?php

namespace App\Http\Requests\Backend\RestaurantCompliance;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;

class UpdateRestaurantComplianceRequest extends BaseFormRequest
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
            'restaurant_id' => ['sometimes', 'exists:restaurants,id'],
            'document_id' => ['nullable', 'exists:media,id'],
            'tax_id_number' => ['sometimes', 'string', 'max:100'],
            'business_license_number' => ['sometimes', 'string', 'max:100'],
        ];
    }
}
