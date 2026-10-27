<?php

namespace App\Http\Requests\Backend\Equipment;

use App\Enums\EquipmentCondition;
use App\Enums\EquipmentStatus;
use App\Http\Requests\BaseFormRequest;
use App\Models\SiteStore;
use Illuminate\Validation\Validator;
use Illuminate\Validation\Rules\Enum;

class StoreEquipmentDispatchRecordRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'equipment_id' => ['required', 'integer', 'exists:equipment,id'],
            'workflow_id' => ['nullable', 'integer', 'exists:approval_workflows,id'],
            'source_site_id' => ['required', 'integer', 'exists:sites,id'],
            'source_store_id' => ['nullable', 'integer', 'exists:site_stores,id'],
            'destination_site_id' => ['required', 'integer', 'exists:sites,id'],
            'destination_store_id' => ['nullable', 'integer', 'exists:site_stores,id'],
            'dispatch_date' => ['required', 'date'],
            'dispatch_time' => ['required', 'date_format:H:i'],
            'mileage_reading' => ['nullable', 'numeric', 'min:0'],
            'hour_meter_reading' => ['nullable', 'numeric', 'min:0'],
            'machine_condition' => ['required', new Enum(EquipmentCondition::class)],
            'working_status' => ['required', new Enum(EquipmentStatus::class)],
            'dispatched_by' => ['nullable', 'integer', 'exists:users,id'],
            'approved_by' => ['nullable', 'integer', 'exists:users,id'],
            'remarks' => ['nullable', 'string'],
            'images' => ['nullable', 'array'],
            'images.*' => ['file', 'max:10240', 'mimes:jpg,jpeg,png,pdf'],
            'image_folder_id' => ['nullable', 'integer', 'exists:media_folders,id', 'required_with:images'],
            'image_category_id' => ['nullable', 'integer', 'exists:media_categories,id', 'required_with:images'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $sourceSiteId = $this->integer('source_site_id');
            $destinationSiteId = $this->integer('destination_site_id');
            $sourceStoreId = $this->integer('source_store_id');
            $destinationStoreId = $this->integer('destination_store_id');

            if ($sourceStoreId > 0 && $sourceSiteId > 0 && ! SiteStore::query()->whereKey($sourceStoreId)->where('site_id', $sourceSiteId)->exists()) {
                $validator->errors()->add('source_store_id', __('The selected source store does not belong to the selected source site.'));
            }

            if ($destinationStoreId > 0 && $destinationSiteId > 0 && ! SiteStore::query()->whereKey($destinationStoreId)->where('site_id', $destinationSiteId)->exists()) {
                $validator->errors()->add('destination_store_id', __('The selected destination store does not belong to the selected destination site.'));
            }

            if ($sourceSiteId > 0 && $destinationSiteId > 0 && $sourceSiteId === $destinationSiteId && $sourceStoreId === $destinationStoreId) {
                $validator->errors()->add('destination_store_id', __('Destination store must be different when the destination site matches the source site.'));
            }
        });
    }
}
