<?php

namespace App\Http\Requests\Admin;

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
     * @return void
     */
    public function rules(): void
    {
        /*
        return [
            // For admin
            'user_id' => [
                'integer',
            ],
            'ad_rank' => [
                'numeric',
                'between:0,100',
            ],
            // For admin





            'title' => [
                'required',
                'string',
                'min:2',
                'max:40',
            ],
            'category_id' => [
                'required',
                Rule::exists('api_categories', 'id')->where(function ($query) {
                    $query->whereNotNull('parent_id');
                }),
            ],
            'brand_id' => [
                new IfBrandRequired,
            ],
            'product_id' => [
                new IfProductRequired,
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
            // The `images` are for store.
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
            // The `added_images` are for update.
            'added_images' => [
                'nullable',
                'array',
                'max:10',
            ],
            'added_images.*' => [
                'numeric',
            ],
            // The `deleted_images` are for update.
            'deleted_images' => [
                'nullable',
                'array',
                'max:20',
            ],
            'deleted_images.*' => [
                'integer',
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
                'in:b,e,s',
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
            'special' => [
                'nullable',
                'boolean',
            ],
            'special_expiration_date' => [
                // It might be used later.
                // 'required_with:special',
                'nullable',
                'date_format:Y-m-d H:i:s',
                'before:'.Carbon::now()->addDays(31)->toDateTimeString(),
                'after:today',
            ],
            'product_condition' => [
                'required',
                'in:n,u'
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
            ],







            'can_answer_from' => [
                'required',
                'date_format:H:i',
            ],
            'can_answer_to' => [
                'required',
                'date_format:H:i',
                'after:can_answer_from',
            ],
            'tags' => [
                'nullable',
                'array',
                new TagExistence,
            ],
            'ad_expiration_date' => [
                'required',
                'date_format:Y-m-d H:i:s',
                'before:'.Carbon::now()->addDays(91)->toDateTimeString(),
                'after:publish_date',
            ],
            'publish_date' => [
                'required',
                'date_format:Y-m-d H:i:s',
                'before:'.Carbon::now()->addDays(31)->toDateTimeString(),
                'after:now',
            ],
        ];
        */
    }
}
