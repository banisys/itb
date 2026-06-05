<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\DB;

class BrandExistence implements Rule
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
     * @param $brand
     * @return bool
     */
    public function passes($attribute, $brand): bool
    {
        if(is_null($brand) || $brand == 'other') {
            return true;
        }

        return DB::table('api_brands')
            ->where('id', $brand)
            ->where('status', 'p')
            ->exists();
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message(): string
    {
        return 'برند نامعتبر است.';
    }
}
