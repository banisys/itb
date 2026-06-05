<?php

namespace App\Http\Requests\Seller;

use App\Rules\XSS;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use App\Rules\AlreadyUploaded;
use App\Rules\NationalCode;

/**
 * Class DocumentRequest
 * @package App\Http\Requests\Seller
 */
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
            'type' => [
                'required',
//                'in:address_document,agency,national_card,business_license',
                new XSS()
            ],
            'business_license_expiration_date' => [
                'nullable',
                'required_with:business_license',
                function($attribute, $value, $fail) {
                    if(Carbon::hasFormat($value, 'Y/m/d') === false) {
                        $fail($attribute.' اشتباه است.');
                    }
                },
                new XSS()
            ],
            'agency_expiration_date' => [
                'nullable',
                'required_with:agency',
                function($attribute, $value, $fail) {
                    if(Carbon::hasFormat($value, 'Y/m/d') === false) {
                        $fail($attribute.' اشتباه است.');
                    }
                },
                new XSS()
            ],
            'national_code' => [
                'nullable',
                'required_with:national_card',
                new NationalCode,
                new XSS()
                // 'digits:10',
            ],
            'address' => [
                'nullable',
                'required_with:address_document',
                'string',
                'max:300',
                new XSS()
            ],
            'address_document' => [
                new AlreadyUploaded,
                new XSS()
                // Not Working!
                // 'dimensions:min_width=300,min_height=300,max_width=2000,max_height=2000'
            ],
            'agency' => [
                new AlreadyUploaded,
                new XSS()
                // Not Working!
                // 'dimensions:min_width=300,min_height=300,max_width=2000,max_height=2000'
            ],
            'national_card' => [
                new AlreadyUploaded,
                new XSS()
                // Not Working!
                // 'dimensions:min_width=300,min_height=300,max_width=2000,max_height=2000'
            ],
            'business_license' => [
                new AlreadyUploaded,
                new XSS()
                // Not Working!
                // 'dimensions:min_width=300,min_height=300,max_width=2000,max_height=2000'
            ],
        ];
    }

}
