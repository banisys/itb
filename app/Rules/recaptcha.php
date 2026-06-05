<?php

namespace App\Rules;

use App\Models\Setting;
use Curl\Curl;
use Illuminate\Contracts\Validation\Rule;

class recaptcha implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * @param string $attribute
     * @param mixed $value
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        if (Setting::get('recaptcha.status') == 1) {
            $curl = new Curl();
            $curl->setOpts([
                CURLOPT_SSL_VERIFYPEER => false,
            ]);
            $curl->post('https://www.google.com/recaptcha/api/siteverify',
                [
                    'secret' => Setting::get('recaptcha.secret'),
                    'response' => $value
                ]
            );

            if ($curl->response && $curl->response->success) {
                return $curl->response->success;
            }
            else {
                return false;
            }
        }

        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message(): string
    {
        return __('reCAPTCHA Error!');
    }

}
