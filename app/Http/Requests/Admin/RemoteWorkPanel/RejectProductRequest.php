<?php

namespace App\Http\Requests\Admin\RemoteWorkPanel;

use Illuminate\Foundation\Http\FormRequest;

class RejectProductRequest extends FormRequest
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
        if (!request()->ids  && count(request()->all()) > 2) {
            $rules = [
                'status' => 'required',
                'reject_cause_id' => 'required',
                'comment' => 'required',
            ];
        }
        return $rules;
    }
}

