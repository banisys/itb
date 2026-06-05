<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Http\Request;

/**
 * Class AlreadyUploaded
 * @package App\Rules
 */
class UnitShowType implements Rule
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
            if($request['filter_status']){
                if(!$data['unit_show_type']){
                    $this->message = 'نوع نمایش واحد الزامی است!';
                }
                if(!in_array($data['unit_show_type'],['multiple','range','check_desc','check_asc'])){
                    $this->message = 'نوع واحد نا معتبر است!';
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
