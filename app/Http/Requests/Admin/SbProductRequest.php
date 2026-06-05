<?php

namespace App\Http\Requests\Admin;


use Illuminate\Foundation\Http\FormRequest;


/**
 * Class SbProductRequest
 * @package App\Http\Requests\Admin
 */
class SbProductRequest extends FormRequest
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
            'name' => 'required',
            'title' => 'required',
            'parent_category_id' => 'required',
            'category_id' => 'required',
            'brand_id' => 'required',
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
            'name.required' => 'نام کالا الزامی است.',
            'title.required' => 'نام انگلیسی الزامی است.',
            'parent_category_id.required' => 'کتگوری اصلی الزامی است.',
            'category_id.required' => 'ساب کتگوری الزامی است.',
            'brand_id.required' => 'برند الزامی است.',
        ];
    }

}
