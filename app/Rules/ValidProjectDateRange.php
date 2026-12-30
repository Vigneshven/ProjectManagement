<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidProjectDateRange implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */

    public function __construct(private $start_date)
    {

    }
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($this->start_date === null || $value === null) {
            return;
        }
        if ($value < $this->start_date) {
            $fail('The end date must be after or equal to the start date');
        }
    }
}
