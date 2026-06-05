<?php

namespace App\Rules;

use App\Models\Unit;
use App\Models\UnitGroup;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Http\Request;

/**
 * Class AlreadyUploaded
 * @package App\Rules
 */
class SelectedUnits implements Rule
{
    private string $message = '';

    public function passes($attribute, $value): bool
    {
        $this->message = '';
        $request = Request::capture()->all();
        try {
            $key = explode('.', $attribute)[1];
            $data = $request['data'][$key];
            $unit_group = UnitGroup::findOrFail($data['unit_group_id']);
            if (!$unit_group->units()->where('id', $value)->exists()) {
                $this->message = 'واحد مدنظر انتخاب شده، در گروه بندی واحد قرار ندارد!';
            }
        } catch (\Exception $e) {
            $this->message = $e->getMessage();
        }
        if ($this->message) {
            return false;
        }
        return true;
    }


    public function message(): string
    {
        return $this->message;
    }

}
