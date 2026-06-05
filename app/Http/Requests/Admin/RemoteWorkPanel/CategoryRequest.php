<?php

namespace App\Http\Requests\Admin\RemoteWorkPanel;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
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
    public function rules()
    {
        $rules = [];
        if(!request()->ids){
            $rules = [
                'name' => 'required',
                'status' => 'required',
                'seo_title' => 'required',
                'seo_meta_description' => 'required',
                'page_up_title' => 'required',
                'page_down_title' => 'required',
                'structure_data' => 'required',
            ];
        }
        return $rules;
    }
}
