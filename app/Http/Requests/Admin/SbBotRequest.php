<?php

namespace App\Http\Requests\Admin;

use App\Rules\sbBotUnique;
use Illuminate\Foundation\Http\FormRequest;


/**
 * Class SbBotRequest
 * @package App\Http\Requests\Admin
 */
class SbBotRequest extends FormRequest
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
            'crawler_type' => 'required',
            'user_id' => [
                'bail',
                'required',
                new sbBotUnique(),
            ],
            'user.bot.cms' => 'required',
            'user.bot.currency' => 'required',
            'user.bot.period' => 'required',
            'user.seller.website' => [
                'bail',
                'required',
                'url',
            ],
            'max_product_changes_count' => 'required',
            'enamad' => ['nullable', 'in:h,d,e,n'],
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
            'user_id.required' => 'انتخاب فروشگاه الزامی است.',
            'user.bot.currency.required' => 'انتخاب واحد پول الزامی است.',
            'user.bot.cms.required' => 'انتخاب CMS الزامی است.',
            'user.bot.period.required' => 'بازه زمانی ربات قیمت خوان الزامی است.',
            'user.seller.website.required' => 'وب سایت الزامی است.',
            'max_product_changes_count.required' => 'حداکثر تعداد درخواست ساخت کالا الزامی است.',
        ];
    }

}
