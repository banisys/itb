<?php

namespace App\Http\Requests\Admin\Crawler;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CrawlerCategoryRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            // 'bot_id' => ['required', 'integer', 'exists:api_crawler_bots,id'],
            // 'link' => ['required'],
            // 'title' => ['required'],
            // 'page' => ['required', 'integer', 'min:1'],
        ];
    }
}
