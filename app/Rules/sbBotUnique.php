<?php

namespace App\Rules;


use App\Models\SbBot;
use App\Models\User;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Route;


/**
 * Class sbBotUnique
 * @package App\Rules
 */
class sbBotUnique implements Rule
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
        $route = Route::current();

        if (stripos($route->getName(), '.store') !== false) {
            return SbBot::where('user_id', $value)->count() === 0;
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
        return trans('validation.sbbot.unique');
    }

}
