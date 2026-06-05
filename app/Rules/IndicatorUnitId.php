<?php

namespace App\Rules;

use App\Models\UnitGroup;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Http\Request;

/**
 * Class AlreadyUploaded
 * @package App\Rules
 */
class IndicatorUnitId implements Rule
{
    private string $message = '';

    /**
     * AlreadyUploaded constructor.
     */
    public function __construct()
    {

    }

    /**
     * @param $attribute
     * @param $value
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $this->message = '';
        $request = Request::capture()->all();
        try {
            $key = explode('.', $attribute)[1];
            $data = $request['data'][$key];
            if ($request['filter_status']) {
                if (!isset($data['indicator_unit_id']) && !$data['indicator_unit_id']) {
                    $this->message = 'انتخاب واحد شاخص الزامی است!';
                } else {
                    $unit_group = UnitGroup::findOrFail($data['unit_group_id']);
                    if (!$unit_group->units()->where('id', $data['indicator_unit_id'])->exists()) {
                        $this->message = 'واحد شاخص انتخاب شده، در گروه بندی واحد قرار ندارد!';
                    }
                }
            }
        } catch (\Exception $e) {
            $this->message = $e->getMessage();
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
