<?php

namespace App\Http\Requests\Backend\PriceRange;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;

class StorePriceRangeRequest extends BaseFormRequest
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
            'label' => 'required|string|max:50|unique:price_ranges,label',
            'description' => 'required|string|max:255',
            'min_avg_price' => 'required|numeric|min:0',
            'max_avg_price' => 'required|numeric|gte:min_avg_price',
        ];
    }
    /**
     * Return Attributes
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
            'label.required' => 'The label field is required.',
            'label.unique' => 'This label already exists. Please choose another.',
            'label.max' => 'The label may not be greater than 50 characters.',

            'description.required' => 'The description field is required.',
            'description.max' => 'The description may not be greater than 255 characters.',

            'min_avg_price.required' => 'The minimum average price is required.',
            'min_avg_price.numeric' => 'The minimum average price must be a number.',
            'min_avg_price.min' => 'The minimum average price must be at least 0.',

            'max_avg_price.required' => 'The maximum average price is required.',
            'max_avg_price.numeric' => 'The maximum average price must be a number.',
            'max_avg_price.gte' => 'The maximum average price must be greater than or equal to the minimum average price.',
        ];
    }
}
