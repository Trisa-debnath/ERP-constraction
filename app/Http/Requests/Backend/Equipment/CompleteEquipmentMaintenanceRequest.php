<?php

namespace App\Http\Requests\Backend\Equipment;

use App\Enums\EquipmentStatus;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rules\Enum;

class CompleteEquipmentMaintenanceRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'completed_at' => ['required', 'date'],
            'service_date' => ['required', 'date'],
            'current_mileage' => ['nullable', 'numeric', 'min:0'],
            'current_hour_meter' => ['nullable', 'numeric', 'min:0'],
            'service_interval_days' => ['nullable', 'integer', 'min:1'],
            'service_interval_mileage' => ['nullable', 'numeric', 'min:0'],
            'service_interval_hours' => ['nullable', 'numeric', 'min:0'],
            'maintenance_description' => ['nullable', 'string'],
            'technician_vendor_name' => ['nullable', 'string', 'max:220'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'repair_status' => ['nullable', 'string', 'max:120'],
            'restore_equipment_status' => ['required', new Enum(EquipmentStatus::class)],
            'remarks' => ['nullable', 'string'],
            'cost_items' => ['nullable', 'array'],
            'cost_items.*.cost_category' => ['nullable', 'string', 'max:120'],
            'cost_items.*.item_name' => ['nullable', 'string', 'max:180'],
            'cost_items.*.quantity' => ['nullable', 'numeric', 'min:0'],
            'cost_items.*.unit_cost' => ['nullable', 'numeric', 'min:0'],
            'cost_items.*.total_cost' => ['nullable', 'numeric', 'min:0'],
            'cost_items.*.notes' => ['nullable', 'string'],
            'completion_images' => ['required', 'array', 'min:1'],
            'completion_images.*' => ['file', 'image', 'max:10240', 'mimes:jpg,jpeg,png'],
            'completion_image_folder_id' => ['required', 'integer', 'exists:media_folders,id'],
            'completion_image_category_id' => ['required', 'integer', 'exists:media_categories,id'],
            'completion_image_notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}
