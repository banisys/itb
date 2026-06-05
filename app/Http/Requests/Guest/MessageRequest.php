<?php

namespace App\Http\Requests\Guest;

use App\Rules\recaptcha;
use App\Rules\XSS;
use App\Models\Setting;
use Illuminate\Foundation\Http\FormRequest;

class MessageRequest extends FormRequest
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
            'email' => ['required', 'string', 'email', 'max:191', new XSS()],
            'website' => ['nullable', 'url', 'max:191', new XSS()],
            'mobile' => ['nullable', 'string', 'max:50', new XSS()],
            'address' => ['nullable', 'string', 'max:300', new XSS()],
            'tel' => ['nullable', 'string', 'max:50', new XSS()],
            'subject' => ['required', 'string', 'max:191', new XSS()],
            'text' => ['required', 'string', 'max:3000', new XSS()],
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

        ];
    }

}
