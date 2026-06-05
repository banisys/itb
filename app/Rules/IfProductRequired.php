<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\DB;

class IfProductRequired implements Rule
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
        $brandId = (int)(request()->brand_id);
        $exists = DB::table('api_products')
                    ->where('brand_id', $brandId)
                    ->first();

        return !($exists && !request()->product_id);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message(): string
    {
        return 'برند الزامی است.';
    }
}
