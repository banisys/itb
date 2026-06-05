<?php

namespace App\Http\Requests\Admin\RemoteWorkPanel;

use Illuminate\Foundation\Http\FormRequest;

class CommentRequest extends FormRequest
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
        if(!request()->ids  && count(request()->all()) > 2){
            $rules = [
                'name' => 'required',
            ];
        }
        return $rules;
    }
}
