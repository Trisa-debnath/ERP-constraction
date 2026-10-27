<?php

namespace App\Http\Requests\Backend\PriceRange;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;

class UpdatePriceRangeRequest extends BaseFormRequest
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
        $id = $this->route('priceRange');

        return [
            'label' => 'sometimes|string|max:50|unique:price_ranges,label,' . $id,
            'description' => 'sometimes|string|max:255',
            'min_avg_price' => 'sometimes|numeric|min:0',
            'max_avg_price' => 'sometimes|numeric|gte:min_avg_price',
        ];
    }
    /**
     * Return Attribute
     */
    public function attributes(): array
    {
        return [
            'label' => 'Label',
            'description' => 'Description',
            'min_avg_price' => 'Minimum Average Price',
            'max_avg_price' => 'Maximum Average Price',
        ];
    }
    /**
     * Validation message
     */
    public function messages(): array
    {
        return [
            'label.unique' => 'This label already exists. Please choose another.',
            'label.max' => 'The label may not be greater than 50 characters.',

            'description.max' => 'The description may not be greater than 255 characters.',

            'min_avg_price.numeric' => 'The minimum average price must be a number.',
            'min_avg_price.min' => 'The minimum average price must be at least 0.',

            'max_avg_price.numeric' => 'The maximum average price must be a number.',
            'max_avg_price.gte' => 'The maximum average price must be greater than or equal to the minimum average price.',
        ];
    }
}
