<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class GCfieldRequest
 * @package App\Http\Requests\Admin
 */
class GCfieldRequest extends FormRequest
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
            'category_id' => ['required'],
            'label' => ['required'],
            'ordering' => ['required'],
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
            'category_id.required' => 'کتگوری الزامی است.',
            'label.required' => 'عنوان گروه الزامی است.',
            'ordering.required' => 'ترتیب گروه الزامی است.',
        ];
    }

}
