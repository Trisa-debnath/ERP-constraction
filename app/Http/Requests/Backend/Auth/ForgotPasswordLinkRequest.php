<?php

namespace App\Http\Requests\Backend\Auth;

use App\Http\Requests\BaseFormRequest;

class ForgotPasswordLinkRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email:rfc'],
        ];
    }
}
