<?php

namespace App\Http\Requests\Backend\Equipment;

use App\Http\Requests\BaseFormRequest;
use App\Models\EquipmentMaintenancePlan;
use Illuminate\Validation\Validator;

class EquipmentMaintenanceRecordRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'equipment_id' => ['required', 'integer', 'exists:equipment,id'],
            'maintenance_plan_id' => ['nullable', 'integer', 'exists:equipment_maintenance_plans,id'],
            'site_id' => ['nullable', 'integer', 'exists:sites,id'],
            'maintenance_type' => ['required', 'string', 'max:150'],
            'service_date' => ['required', 'date'],
            'next_service_date' => ['nullable', 'date'],
            'current_mileage' => ['nullable', 'numeric', 'min:0'],
            'current_hour_meter' => ['nullable', 'numeric', 'min:0'],
            'service_interval_days' => ['nullable', 'integer', 'min:1'],
            'service_interval_mileage' => ['nullable', 'numeric', 'min:0'],
            'service_interval_hours' => ['nullable', 'numeric', 'min:0'],
            'next_service_mileage' => ['nullable', 'numeric', 'min:0'],
            'next_service_hour_meter' => ['nullable', 'numeric', 'min:0'],
            'maintenance_description' => ['required', 'string'],
            'technician_vendor_name' => ['nullable', 'string', 'max:220'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'repair_status' => ['nullable', 'string', 'max:120'],
            'remarks' => ['nullable', 'string'],
            'attachment_file' => ['nullable', 'file', 'max:10240', 'mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx'],
            'attachment_folder_id' => ['nullable', 'integer', 'exists:media_folders,id'],
            'attachment_category_id' => ['nullable', 'integer', 'exists:media_categories,id', 'required_with:attachment_file'],
            'attachment_notes' => ['nullable', 'string', 'max:500'],
            'cost_items' => ['nullable', 'array'],
            'cost_items.*.cost_category' => ['nullable', 'string', 'max:120'],
            'cost_items.*.item_name' => ['nullable', 'string', 'max:180'],
            'cost_items.*.quantity' => ['nullable', 'numeric', 'min:0'],
            'cost_items.*.unit_cost' => ['nullable', 'numeric', 'min:0'],
            'cost_items.*.total_cost' => ['nullable', 'numeric', 'min:0'],
            'cost_items.*.notes' => ['nullable', 'string'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $equipmentId = $this->integer('equipment_id');
            $planId = $this->integer('maintenance_plan_id');

            if (! $equipmentId || ! $planId) {
                return;
            }

            $belongsToEquipment = EquipmentMaintenancePlan::query()
                ->whereKey($planId)
                ->where('equipment_id', $equipmentId)
                ->exists();

            if (! $belongsToEquipment) {
                $validator->errors()->add('maintenance_plan_id', __('The selected maintenance plan does not belong to the selected equipment.'));
            }
        });
    }
}
