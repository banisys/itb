<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\DB;

class IfBrandRequired implements Rule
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
        $categoryId = (int)(request()->category_id);
        $exists = DB::table('api_brand_category')
                    ->where('category_id', $categoryId)
                    ->first();

        return !($exists && !request()->brand_id);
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
