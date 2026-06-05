<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class SbBotLogRequest
 * @package App\Http\Requests\Admin
 */
class SbBotLogRequest extends FormRequest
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
            'sb_bot_log_id' => [
                'required_without:sb_bot_id',
                'exists:api_sb_bot_logs,id',
            ],
            'sb_bot_id' => [
                'required_without:sb_bot_log_id',
                'exists:api_sb_bots,id',
            ],
            'text' => [
                'required',
                'string',
                'min:5',
                'max:512',
            ],
        ];
    }
}
