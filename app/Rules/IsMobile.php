<?php

namespace App\Rules;

use App\Helpers\Helper;
use Illuminate\Contracts\Validation\Rule;

class IsMobile implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param string $attribute
     * @param $mobile
     * @return bool
     */
    public function passes($attribute, $mobile): bool
    {
        if(!empty($mobile)) {
            $mobile = Helper::convertToLatinNumbers(ltrim($mobile, '0'));

            return preg_match('/^(9|09)\d{9}$/', $mobile);
        }

        return false;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message(): string
    {
        return 'شماره همراه نامعتبر است.';
    }
}
