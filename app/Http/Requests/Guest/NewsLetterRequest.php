<?php

namespace App\Http\Requests\Guest;

use App\Rules\XSS;
use Illuminate\Foundation\Http\FormRequest;

class NewsLetterRequest extends FormRequest
{

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'max:191', 'unique:api_subscribers', new XSS()],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'email.email' => 'یک ایمیل معتبر وارد کنید!',
            'email.unique' => 'این ایمیل قبلا ثبت گردیده است!',
            'email.required' => 'آدرس ایمیل وارد نشده است!',
            'email.max' => 'آدرس ایمیل نباید بیش از 191 کاراکتر باشد!',
        ];
    }

}
