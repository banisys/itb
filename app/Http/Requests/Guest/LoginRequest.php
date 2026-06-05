<?php

namespace App\Http\Requests\Guest;

use App\Rules\recaptcha;
use App\Models\Setting;
use Illuminate\Foundation\Http\FormRequest;
use App\Rules\XSS;

class LoginRequest extends FormRequest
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
            'email' => ['required', new XSS()],
            'password' => ['required'],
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
        return [];
    }

}
