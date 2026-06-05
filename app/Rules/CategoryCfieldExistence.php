<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\DB;

class CategoryCfieldExistence implements Rule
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
     * @param $cfields
     * @return bool
     */
    public function passes($attribute, $cfields): bool
    {
        if($categoryId = (int)(request()->category_id)) {
            if(is_array($cfields)) {
                $cfields = array_keys($cfields);

                $cfieldsFound = DB::table('api_cfields')
                    ->whereIn('id', $cfields)
                    ->get()
                    ->pluck('id')
                    ->toArray();

                $existingCount = DB::table('api_category_cfield')
                    ->whereIn('cfield_id', $cfieldsFound)
                    ->where('category_id', (int)($categoryId))
                    ->where('ad', true)
                    ->count();

                return $existingCount === count($cfields);
            }
        } else {
            return true;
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
        return 'ویژگیهای وارد شده نامعتبر اند.';
    }
}
