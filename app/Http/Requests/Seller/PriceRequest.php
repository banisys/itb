<?php

namespace App\Http\Requests\Seller;

use App\Rules\XSS;
use Illuminate\Foundation\Http\FormRequest;

class PriceRequest extends FormRequest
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
            'product_id' => ['required', new XSS()],
            'amount' => ['required', new XSS()],
            'guaranty_duration' => ['numeric', 'min:0', 'max:120', new XSS()],
            'bot_url' => ['nullable', 'url', new XSS()],
            'description' => ['max:100', new XSS()],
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
            'amount.required' => 'فیلد قیمت الزامی است!',
        ];
    }

}
