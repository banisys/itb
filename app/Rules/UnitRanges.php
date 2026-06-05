<?php

namespace App\Rules;

use App\Models\Unit;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Http\Request;

/**
 * Class AlreadyUploaded
 * @package App\Rules
 */
class UnitRanges implements Rule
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
        $request = Request::capture()->all();
        try {
            $key = explode('.', $attribute)[1];
            $data = $request['data'][$key];
            if ($data['unit_show_type'] === 'multiple' && $request['filter_status']) {
                if (!$value) {
                    $this->message = 'نوع نمایش واحد بازه ایست، انتخاب بازه ها الزامی است!';
                } else {
                    $messages = [];
                    foreach ($value as $range) {
                        if (!isset($range['unit_id']) || !$range['unit_id']) {
                            $message = 'انتخاب واحد در بازه های انتخابی الزامی است!';
                            if (!in_array($message, $messages)) {
                                $messages[] = $message;
                            }
                        } else {
                            $unit = Unit::findOrFail($range['unit_id']);
                            if ($unit->unit_group_id !== $data['unit_group_id']) {
                                $message = 'عدم تطابق واحد شاخص با گروه واحدی انتخاب شده!';
                                if (!in_array($message, $messages)) {
                                    $messages[] = $message;
                                }
                            }
                        }
                        if (!$range['min'] && !$range['max']) {
                            $message = '(از) و (تا) در بازه های انتخابی نمی تواند خالی باشد!';
                            if (!in_array($message, $messages)) {
                                $messages[] = $message;
                            }
                        }
                        if ($range['ordering'] === null) {
                            $message = 'ترتیب بندی در بازه های انتخابی نمی تواند خالی باشد!';
                            if (!in_array($message, $messages)) {
                                $messages[] = $message;
                            }
                        }
                    }
                    $this->message = implode(" ", $messages);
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
