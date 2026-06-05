<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;


/**
 * Class FQDN
 * @package App\Rules
 */
class UnitsSensitiveULUnique implements Rule
{

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct($group)
    {
        $this->group = $group;
    }


    /**
     * Determine if the validation rule passes.
     *
     * @param string $attribute
     * @param mixed $value
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        return !$this->group->units()->whereRaw('BINARY  wp_api_units.symbol =' . '"' . $value . '"')->exists();
    }


    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message(): string
    {
        return 'مقدار نمی تواند تکراری باشد!';
    }

}
