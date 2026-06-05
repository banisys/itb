<?php

namespace App\Http\Requests\Admin\RemoteWorkPanel;

use Illuminate\Foundation\Http\FormRequest;

class SiteLinkRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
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
        $rules = [];
        if(!request()->ids  && count(request()->all()) > 2){
            $rules = [
                'link' => 'required',
                'is_product' => 'required',
                'bot_id' => 'required',
                'status' => 'required'
            ];
        }
        return $rules;
    }
}
