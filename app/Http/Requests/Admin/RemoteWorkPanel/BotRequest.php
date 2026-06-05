<?php

namespace App\Http\Requests\Admin\RemoteWorkPanel;

use Illuminate\Foundation\Http\FormRequest;

class BotRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
  
    public function rules()
    {
        $rules = [];
        if (!request()->ids && count(request()->all()) > 2) {
            $rules = [
                'currency' => 'required',
                'period' => 'required',
                'is_ssr' => 'required',
                'status' => 'required',
            ];
            if (request()->method == 'POST') {
                $rules = (object) ['seller_id' => 'required', ...$rules];
            }
        }



        return $rules;
    }
}
