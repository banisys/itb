<?php

namespace App\Http\Requests\Guest;

use App\Rules\XSS;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SellerRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:191', new XSS()],
            'email' => ['nullable', 'string', 'email', 'max:191', 'unique:api_users', new XSS()],
            'city_id' => ['required', new XSS()],
            //'mobile' => ['required', 'unique_mobile','regex:/(09)[0-9]{9}/', 'size:11', new XSS()],
            'store_name' => ['required', 'max:191', new XSS()],
            //'password' => ['required', 'string', 'min:6'],
            //'ret_password' => ['required', 'same:password'],
            'telegram' => ['nullable', 'url', new XSS()],
            'linkedin' => ['nullable', 'url', new XSS()],
            'instagram' => ['nullable', 'url', new XSS()],
            'website' => ['nullable', 'url', new XSS()],
            'tel' => ['required', 'max:191', new XSS()],
            'address' => ['required', 'max:300', new XSS()],
            'agreement' => ['required', new XSS()],
            'gender' => [Rule::in(['male', 'female'])],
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
            'password.required' => 'The password field is required.',
            'ret_password.required' => 'The ret password field is required.',
            'mobile.max' => 'فیلد موبایل باید با صفر در ابتدای آن 11 کاراکتر باشد.',
            'mobile.min' => 'فیلد موبایل باید با صفر در ابتدای آن 11 کاراکتر باشد.',
            'agreement.required' => 'لطفا تفاهم نامه را مطالعه کرده و شرایط آن را بپذیرید!'
        ];
    }

}
