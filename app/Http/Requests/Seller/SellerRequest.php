<?php

namespace App\Http\Requests\Seller;

use App\Rules\XSS;
use Illuminate\Foundation\Http\FormRequest;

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
            'manager_email' => ['required', 'string', 'email', 'max:191', new XSS()],
            'manager_name' => ['required', 'max:191', new XSS()],
            'mobile' => ['required', 'max:50', new XSS()],
            'telegram' => ['nullable', 'url', new XSS()],
            'linkedin' => ['nullable', 'url', new XSS()],
            'instagram' => ['nullable', 'url', new XSS()],
            'tel' => ['required', 'max:191', new XSS()],
        ];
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
