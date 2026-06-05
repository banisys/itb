<?php

namespace App\Http\Requests\Guest;

use App\Rules\XSS;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class CareerRequest
 * @package App\Http\Requests\Guest
 */
class CareerRequest extends FormRequest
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
            'name' => ['required', 'string', 'min:5', 'max:191', new XSS()],
            'email' => ['required', 'email', 'max:191', new XSS()],
            'mobile' => ['required', 'digits_between:10,11', new XSS()],
            'married' => ['nullable', 'boolean', new XSS()],
            'address' => ['required', 'string', 'min:5', 'max:191', new XSS()],
            'date_of_birth' => ['required', 'date_format:Y-m-d', 'before:-18 years', new XSS()],
            'education' => ['required', 'string', 'min:3', 'max:191', new XSS()],
            'certificate' => ['required', 'string', 'min:3', 'max:191', new XSS()],
            'position' => ['required', 'string', 'min:3', 'max:191', new XSS()],
            'description' => ['nullable', 'string', 'min:3', 'max:1000', new XSS()],
            'resume' => ['required', 'file', 'mimetypes:application/pdf', 'mimes:pdf', 'min:1', 'max:5000', new XSS()],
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
            'date_of_birth.before' => 'تاریخ تولد صحیح نیست.',
            'date_of_birth.date_format' => 'تاریخ تولد صحیح نیست.',
        ];
    }

}
