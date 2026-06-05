<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\AlreadyUploaded;
use App\Rules\NationalCode;

class DocumentRequest extends FormRequest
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
            'user_id' => [
                'required',
                'exists:api_users,id',
            ],
            'type' => [
                'required',
                'in:address_document,agency,national_card,business_license',
            ],
            'business_license_expiration_date' => [
                'nullable',
                'required_with:business_license',
                'date_format:Y/m/d',
            ],
            'agency_expiration_date' => [
                'nullable',
                'required_with:agency',
                'date_format:Y/m/d',
            ],
            'national_code' => [
                'nullable',
                'required_with:national_card',
                new NationalCode,
            ],
            'address' => [
                'nullable',
                'required_with:address_document',
                'string',
                'max:300',
            ],
            'address_document' => [
                new AlreadyUploaded,
            ],
            'agency' => [
                new AlreadyUploaded,
            ],
            'national_card' => [
                new AlreadyUploaded,
            ],
            'business_license' => [
                new AlreadyUploaded,
            ],
        ];
    }
}
