<?php

namespace App\Http\Requests\Backend\Equipment;

use App\Enums\EquipmentCondition;
use App\Enums\EquipmentStatus;
use App\Http\Requests\BaseFormRequest;
use App\Models\SiteStore;
use Illuminate\Validation\Rules\Enum;

class StoreEquipmentArrivalRecordRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'equipment_id' => ['required', 'integer', 'exists:equipment,id'],
            'site_id' => ['required', 'integer', 'exists:sites,id'],
            'destination_store_id' => ['nullable', 'integer', 'exists:site_stores,id'],
            'arrival_date' => ['required', 'date'],
            'arrival_time' => ['required', 'date_format:H:i'],
            'receipt_mileage_reading' => ['nullable', 'numeric', 'min:0'],
            'receipt_hour_meter_reading' => ['nullable', 'numeric', 'min:0'],
            'receipt_condition' => ['required', new Enum(EquipmentCondition::class)],
            'receipt_working_status' => ['required', new Enum(EquipmentStatus::class)],
            'receipt_location' => ['required', 'string', 'max:255'],
            'received_by' => ['nullable', 'integer', 'exists:users,id'],
            'approved_by' => ['nullable', 'integer', 'exists:users,id'],
            'discrepancy_notes' => ['nullable', 'string'],
            'discrepancy_data' => ['nullable', 'array'],
            'images' => ['nullable', 'array'],
            'images.*' => ['file', 'max:10240', 'mimes:jpg,jpeg,png,pdf'],
            'image_folder_id' => ['nullable', 'integer', 'exists:media_folders,id', 'required_with:images'],
            'image_category_id' => ['nullable', 'integer', 'exists:media_categories,id', 'required_with:images'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $siteId = $this->integer('site_id');
            $storeId = $this->integer('destination_store_id');

            if ($storeId > 0 && $siteId > 0 && ! SiteStore::query()->whereKey($storeId)->where('site_id', $siteId)->exists()) {
                $validator->errors()->add('destination_store_id', __('The selected arrival store does not belong to the selected site.'));
            }
        });
    }
}
