<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SpecialSuggestionRequest extends FormRequest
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
            //'image' => 'mimes:jpg,jpeg,png,gif',
            /*'button1' => 'required|max:191',
            'button2' => 'required|max:191',
            'button1_link' => 'required|max:500',
            'button2_link' => 'required|max:500',
            'start_at' => 'required',
            'end_at' => 'required',
            'price' => 'required',
            'price_with_discount' => 'required',*/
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
