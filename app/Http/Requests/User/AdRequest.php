<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class AdRequest extends FormRequest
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
        return [];
        /*
        return [
            'title' => [
                'required',
                'string',
                'min:2',
                'max:191',
            ],
            'category_id' => [
                'required',
                Rule::exists('api_categories', 'id')->where(function ($query) {
                    $query->whereNotNull('parent_id');
                }),
            ],
            'cfields' => [
                'nullable',
                'array',
                new CategoryCfieldExistence,
            ],
            'cfields.*' => [
                'nullable',
                'string',
                'min:2',
                'max:191',
            ],
            'district_id' => [
                'required',
                'exists:api_districts,id',
            ],
            'images' => [
                'nullable',
                'array',
                'max:10',
            ],
            'images.*' => [
                'image',
                'mimetypes:image/jpeg,image/png',
                'mimes:jpeg,png',
            ],
            'guaranty_id' => [
                'nullable',
                'required_with:guaranty_duration',
                'exists:api_guaranties,id',
            ],
            'guaranty_duration' => [
                'nullable',
                'required_with:guaranty_id',
                'numeric',
                'between:1,255',
            ],
            'ad_type' => [
                'required',
                'in:e,s'
            ],
            'price_type' => [
                'required',
                'in:d,f,p'
            ],
            'price' => [
                'nullable',
                'required_if:price_type,p',
                'numeric',
                'between:1,10000000000',
            ],
            'genuineness' => [
                'required',
                'in:o,c,h'
            ],
            'liftup' => [
                'nullable',
                'boolean',
            ],
            'status' => [
                'required',
                'in:p,u'
            ],
            'product_condition' => [
                'required',
                'in:n,u,nr'
            ],
            'sell_reason' => [
                'nullable',
                'min:4',
                'max:1000'
            ],
            'description' => [
                'nullable',
                'min:4',
                'max:1000'
            ],
            'link' => [
                'nullable',
                'string',
                'min:5',
                'max:191',
                function ($attribute, $value, $fail) {
                    if(!auth()->user()->seller) {
                        $fail('لینک نامعتبر است.');
                    }
                },
            ],
            'can_answer_from' => [
                'required',
                'date_format:H:i',
            ],
            'can_answer_to' => [
                'required',
                'date_format:H:i',
            ],
            'stars' => [
                'required',
                'numeric',
                'between:0,5',
            ],
            'tags' => [
                'nullable',
                'array',
                new TagExistence,
            ],
            'expiration_date' => [
                'required',
                'date_format:Y-m-d H:i:s',
                'after:yesterday',
                'before:'.Carbon::now()->addDays(7)->toDateTimeString(),
            ],
        ];*/
    }
}
