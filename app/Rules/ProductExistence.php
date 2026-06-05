<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\DB;

class ProductExistence implements Rule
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
     * @param $product
     * @return bool
     */
    public function passes($attribute, $product)
    {
        $categoryId = (int)(request()->category_id);
        $brandId = (int)(request()->brand_id);

        if(isset($product)) {
            return DB::table('api_products')
                    ->where('id', $product)
                    ->where('status', 'p')
                    ->where('category_id', $categoryId)
                    ->where('brand_id', $brandId)
                    ->exists();
        }

        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message(): string
    {
        return 'مدل نامعتبر است.';
    }
}
