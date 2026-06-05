<?php

namespace App\Http\Requests\Guest;

use App\Rules\recaptcha;
use App\Rules\XSS;
use Illuminate\Foundation\Http\FormRequest;

class CommentRequest extends FormRequest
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
        /*if (Setting::get('recaptcha.status') == 1) {
            $result['g-recaptcha-response'] = ['required', new recaptcha];
        }*/

        return [
            'name1' => ['required', 'string', 'max:191', new XSS()],
            'email' => ['required', 'string', 'email', 'max:191', new XSS()],
            'website' => ['nullable', 'url', 'max:191', new XSS()],
            'text' => ['required', 'string', 'max:3000', new XSS()],
            'commentable_id' => ['required', 'numeric'],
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
            'name1.required' => 'نام و نام خانوادگی الزامی است.',
            'text.required' => 'دیدگاه خود را وارد نکرده اید.',
        ];
    }

}
