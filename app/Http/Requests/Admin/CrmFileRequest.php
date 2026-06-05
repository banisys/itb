<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CrmFileRequest extends FormRequest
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
            'store_name' => 'required|max:191',
            'user_city_id' => 'required',
            'address' => 'required|max:300|min:4',
            'activity_description' => 'required|min:20',
            'user_mobile' => 'required|max:191',
            'tel' => 'required|max:191',
            'pre_tel' => 'required|max:3',
            'user_name' => 'required|string|max:191',
            'user_email' => 'nullable|email|max:191',

            'manager_email' => 'nullable|email|max:191',
            'manager_name' => 'nullable|max:191',

            'telegram' => 'nullable|url',
            'linkedin' => 'nullable|url',
            'instagram' => 'nullable|url',
            'website' => 'nullable|url',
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
