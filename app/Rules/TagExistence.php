<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\Tag;

class TagExistence implements Rule
{

    /**
     * Determine if the validation rule passes.
     *
     * @param string $attribute
     * @param $tags
     * @return bool
     */
    public function passes($attribute, $tags): bool
    {
        if(empty($tags)) {
            return true;
        }

        return Tag::whereIn('id', $tags)->count() == count($tags);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message(): string
    {
        return 'تگ نامعتبر است.';
    }
}
