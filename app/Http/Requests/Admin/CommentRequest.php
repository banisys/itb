<?php

namespace App\Http\Requests\Admin;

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
        $result = [
            'text' =>  ['required', 'string', 'max:3000', new XSS()],
            'created_at_fa' => 'required',
        ];

        if (!$this->input('user_id')) {
            $result['name'] = 'required';
            $result['email'] = 'required';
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
            'text.required' => 'فیلد متن الزامی است.',
            'created_at_fa.required' => 'فیلد تاریخ الزامی است.',
        ];
    }

}
