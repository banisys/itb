<?php

namespace App\Http\Requests\Guest;

use App\Rules\recaptcha;
use App\Rules\XSS;
use App\Models\Setting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
        $result = [
            'name' => ['required', 'string', 'max:191', new XSS()],
            'email' => ['required', 'string', 'email', 'max:191', 'unique:api_users', new XSS()],
            'mobile' => ['required', 'unique_mobile','regex:/(09)[0-9]{9}/', 'size:11', new XSS()],
            'password' => ['required', 'string', 'min:6'],
            'ret_password' => ['required', 'same:password'],
            'gender' => [Rule::in(['male', 'female'])],
        ];

        if (Setting::get('recaptcha.status') == 1) {
            $result['g-recaptcha-response'] = ['required', new recaptcha];
        }

        return $result;
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'password.required' => 'The password field is required.',
            'ret_password.required' => 'The ret password field is required.',
            'mobile.max' => 'فیلد موبایل باید با صفر در ابتدای آن 11 کاراکتر باشد.',
            'mobile.min' => 'فیلد موبایل باید با صفر در ابتدای آن 11 کاراکتر باشد.',
        ];
    }

}
