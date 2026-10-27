<?php

namespace App\Rules;

use App\Enums\Roles;
use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class IsAdmin implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $user = User::find($value);

        if (!$user || $user->hasRole(Roles::Driver->value) || $user->hasRole(Roles::Customer->value) || $user->hasRole(Roles::Restaurant->value)) {
            $fail('The selected user is not an admin.');
        }
    }
}
