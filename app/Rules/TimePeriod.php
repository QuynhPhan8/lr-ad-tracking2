<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class TimePeriod implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!preg_match('/^(current)|\d{4}(0[1-9]|1[012])$/', $value)) {
            $fail('The :attribute must be valid month.');
        }
    }
}