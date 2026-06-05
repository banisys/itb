<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ItTakhfifServiceRequest extends FormRequest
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
            'user_id' => 'required',
            'start_at_fa' => 'required',
            'end_at_fa' => 'required',
            'type' => ['required', Rule::in(['new', 'renew'])],
            'amount' => 'required',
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
            'user_id.required' => 'فروشگاه انتخاب نشده است.',
            'start_at_fa.required' => 'تاریخ شروع تنظیم نشده است.',
            'end_at_fa.required' => 'تاریخ پایان تنظیم نشده است.',
            'type.required' => 'نوع قرارداد تعیین نشده است.',
            'type.in' => 'نوع قرارداد نا معتبر است.',
            'amount.required' => 'مبلغ قرارداد وارد نشده است.',
        ];
    }

}
