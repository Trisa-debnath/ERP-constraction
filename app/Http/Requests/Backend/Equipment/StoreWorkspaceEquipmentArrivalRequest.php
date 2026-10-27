<?php

namespace App\Http\Requests\Backend\Equipment;

class StoreWorkspaceEquipmentArrivalRequest extends ReceiveEquipmentMovementRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'movement_id' => ['required', 'integer', 'exists:equipment_movements,id'],
        ]);
    }
}
