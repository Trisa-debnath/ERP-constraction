<?php

namespace App\Http\Requests\Backend\Equipment;

class StoreWorkspaceEquipmentMovementRequest extends StoreEquipmentMovementRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'equipment_id' => ['required', 'integer', 'exists:equipment,id'],
        ]);
    }
}
