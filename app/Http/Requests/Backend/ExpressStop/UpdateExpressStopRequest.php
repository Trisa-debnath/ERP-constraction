<?php

namespace App\Http\Requests\Backend\ExpressStop;

use App\Http\Requests\BaseFormRequest;

class UpdateExpressStopRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'stop_serial'  => ['nullable', 'integer', 'min:0'],
            'address'      => ['required', 'string', 'max:500'],
            'latitude'     => ['required', 'numeric', 'between:-90,90'],
            'longitude'    => ['required', 'numeric', 'between:-180,180'],
            'phone_code'   => ['nullable', 'string', 'max:10'],
            'phone_number' => ['nullable', 'string', 'max:20'],
        ];
    }
}
