<?php

namespace App\Rules;


use App\Models\UnitGroup;
use Illuminate\Contracts\Validation\Rule;

/**
 * Class AlreadyUploaded
 * @package App\Rules
 */
class UnitGroupId implements Rule
{
    private string $message = '';

    /**
     * @param $attribute
     * @param $value
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $this->message = '';
        if (!UnitGroup::find($value)) {
            $this->message = 'گروه واحد ها پیدا نشد!';
        }
        if ($this->message) {
            return false;
        }
        return true;
    }


    /**
     * @return string
     */
    public function message(): string
    {
        return $this->message;
    }

}
