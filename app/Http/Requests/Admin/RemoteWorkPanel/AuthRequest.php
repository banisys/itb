<?php

namespace App\Http\Requests\Admin\RemoteWorkPanel;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class AuthRequest extends FormRequest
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
     * @param Request $request
     * @return array
     */
    public function rules(Request $request): array
    {
        $rules = ['username' => 'required'];
        if(strpos(request()->url(),'/login') ){
            $rules['password'] = 'required';
        }elseif(strpos(request()->url(),'/update-password')){
            $rules['newPassword'] = 'required';
            $rules['code'] = 'required';
        }
        return $rules;
    }
}
