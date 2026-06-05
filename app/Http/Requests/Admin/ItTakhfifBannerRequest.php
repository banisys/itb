<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ItTakhfifBannerRequest extends FormRequest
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
            'it_takhfif_service_id' => 'required',
            'title' => 'required',
            'link_owner' => 'required|url',
            'link_image' => 'required|url',
            'link_title' => 'required|url',
            'price' => 'required',
            'price_with_discount' => 'required',
            'start_at_fa' => 'required',
            'end_at_fa' => 'required',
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
            'it_takhfif_service_if.required' => 'قرارداد معتبر نیست.',
            'start_at_fa.required' => 'تاریخ شروع تنظیم نشده است.',
            'end_at_fa.required' => 'تاریخ پایان تنظیم نشده است.',
            'price.required' => 'قیمت اصلی وارد نشده است.',
            'price_with_discount.required' => 'قیمت با تخفیف وارد نشده است.',
        ];
    }

}
