<?php

namespace App\Http\Requests\Backend\RestaurantHour;

use App\Enums\DayOfWeek;
use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;

class UpdateRestaurantHourRequest extends BaseFormRequest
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
            'restaurant_id' => 'sometimes|exists:restaurants,id',
            'day' => 'sometimes|integer',  'day' => ['required','in:'.implode(','. DayOfWeek::getValues())],
            'open_time' => 'sometimes|string|max:120',
            'close_time' => 'sometimes|string|max:120',
            'avg_preparation_time' => 'sometimes|integer',
            'last_order_time' => 'sometimes|integer'
        ];
    }
    /**
     * Validation message
     */
    public function messages(): array
    {
        return [
            'restaurant_id.exists' => __('This ID not exists in Restaurant Table'),

            'day.integer' => __('The Day field Must be a number'),

            'open_time.max' =>  __('Open Time field within 120 character'),

            'close_time.max' =>  __('Close Time field within 120 character'),

            'avg_preparation_time.integer' => __('Time must be a number'),

            'last_order_time.integer' => __('Time must be a number')
        ];
    }

    /**
     * Return Attribute
     */
    public function attributes(): array
    {
        return [
            'restaurant_id' => 'Restaurant ID',
            'day' => 'Day',
            'open_time' => 'Open Time',
            'close_time' => 'Close Time',
            'avg_preparation_time' => 'Average Preparation Time',
            'last_order_time' => 'Last Order Time'
        ];
    }
}
