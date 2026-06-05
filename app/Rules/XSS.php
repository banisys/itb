<?php

namespace App\Rules;


use Illuminate\Contracts\Validation\Rule;


/**
 * Class FQDN
 * @package App\Rules
 */
class XSS implements Rule
{
    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        return !str_contains($value, '<');
        // ScRiPt
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message(): string
    {
        return 'اطلاعات ورودی معتبر نیست!';
    }

}
