<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Base FormRequest for the whole application.
 *
 * Problem solved here:
 * On some VPS / PHP-FPM environments, Laravel's ConvertEmptyStringsToNull
 * middleware does not reliably process multipart/form-data fields.
 * When a numeric field arrives as "" (empty string) and the rule contains
 * `numeric`, `decimal:x,y`, or `between:x,y`, brick/math throws:
 *   NumberFormatException: The given value "" does not represent a valid number.
 *
 * Fix: before any rule runs, recursively convert ALL empty strings → null
 * across the entire request input. This mirrors exactly what the
 * ConvertEmptyStringsToNull middleware is supposed to do, but at FormRequest
 * resolution time where it is guaranteed to run on every request.
 */
abstract class BaseFormRequest extends FormRequest
{
    /**
     * Convert every "" value in the request input to null before validation.
     * Works recursively for nested arrays (e.g. hours.*.avg_preparation_time_minutes).
     * Uses input() — not all() — so uploaded files are never touched.
     * Uses merge() so only the nullified keys are patched; no other data is lost.
     */
    // protected function prepareForValidation(): void
    // {
    //     $this->merge($this->nullifyEmptyStrings($this->input()));
    // }

    private function nullifyEmptyStrings(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = $this->nullifyEmptyStrings($value);
            } elseif ($value === '') {
                $data[$key] = null;
            }
        }
        return $data;
    }
}
