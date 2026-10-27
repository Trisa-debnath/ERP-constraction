<?php

namespace App\Http\Requests\Backend\Equipment;

use App\Enums\EquipmentCondition;
use App\Enums\EquipmentStatus;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rules\Enum;

class ReceiveEquipmentMovementRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'received_at' => ['required', 'date'],
            'destination_store_id' => ['nullable', 'integer', 'exists:site_stores,id'],
            'receipt_mileage_reading' => ['nullable', 'numeric', 'min:0'],
            'receipt_hour_meter_reading' => ['nullable', 'numeric', 'min:0'],
            'receipt_condition' => ['required', new Enum(EquipmentCondition::class)],
            'receipt_working_status' => ['required', new Enum(EquipmentStatus::class)],
            'receipt_location' => ['required', 'string', 'max:255'],
            'discrepancy_notes' => ['nullable', 'string'],
            'discrepancy_data' => ['nullable', 'array'],
            'images' => ['nullable', 'array'],
            'images.*' => ['file', 'max:10240', 'mimes:jpg,jpeg,png,pdf'],
            'image_folder_id' => ['nullable', 'integer', 'exists:media_folders,id', 'required_with:images'],
            'image_category_id' => ['nullable', 'integer', 'exists:media_categories,id', 'required_with:images'],
        ];
    }
}
