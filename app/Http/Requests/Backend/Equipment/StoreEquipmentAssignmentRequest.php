<?php

namespace App\Http\Requests\Backend\Equipment;

use App\Enums\EquipmentCondition;
use App\Enums\EquipmentStatus;
use App\Http\Requests\BaseFormRequest;
use App\Models\Equipment;
use App\Models\SiteStore;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreEquipmentAssignmentRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'equipment_id' => ['nullable', 'integer', 'exists:equipment,id'],
            'site_id' => ['required', 'integer', 'exists:sites,id'],
            'store_id' => ['required', 'integer', 'exists:site_stores,id'],
            'assigned_from' => ['required', 'date'],
            'received_by' => ['nullable', 'integer', 'exists:users,id'],
            'start_mileage' => ['nullable', 'numeric', 'min:0'],
            'start_hour_meter' => ['nullable', 'numeric', 'min:0'],
            'condition_on_assignment' => ['nullable', Rule::in(EquipmentCondition::values())],
            'working_status' => ['nullable', Rule::in(EquipmentStatus::values())],
            'current_location' => ['nullable', 'string', 'max:255'],
            'remarks' => ['nullable', 'string'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $siteId = $this->integer('site_id');
            $storeId = $this->integer('store_id');
            $equipmentId = $this->integer('equipment_id');

            if ($siteId && $storeId) {
                $matchesSite = SiteStore::query()
                    ->whereKey($storeId)
                    ->where('site_id', $siteId)
                    ->exists();

                if (! $matchesSite) {
                    $validator->errors()->add('store_id', __('The selected store does not belong to the selected site.'));
                }
            }

            if (! $equipmentId) {
                return;
            }

            $equipment = Equipment::query()->select(['id', 'assigned_site_id'])->find($equipmentId);

            if (! $equipment?->assigned_site_id) {
                $validator->errors()->add('equipment_id', __('The selected equipment must have a current site before you can assign it to a store.'));

                return;
            }

            if ($siteId !== (int) $equipment->assigned_site_id) {
                $validator->errors()->add('site_id', __('The assignment site must match the equipment current site. Use movement actions to change sites.'));
            }
        });
    }
}
