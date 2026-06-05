<?php

namespace App\Http\Requests\Admin\RemoteWorkPanel;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize() : bool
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
        $rules = [];
        if(!request()->ids  && count(request()->all()) > 2){
            $rules = [
                'seller_id' => 'required',
                'name' => 'required',
                'category_id' => 'required',
                'brand_id' => 'required',
                'title' => 'required',
            ];
        }
        return $rules;
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'seller_id.required' => 'Created for field is required!',
        ];
    }
}
