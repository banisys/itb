<?php

namespace App\Http\Requests\User;

use App\Rules\XSS;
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
        return [
            'name' => ['required', 'string', 'max:191', new XSS()],
            'city_id' => ['required', 'exists:api_cities,id', new XSS()],
            'birth_date' => ['required', 'date_format:Y-m-d', 'before:-7 years', new XSS()],
            'gender' => ['required', Rule::in(['male', 'female'])],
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
