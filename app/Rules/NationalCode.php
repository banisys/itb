<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Helpers\Helper;

/**
 * Class NationalCode
 * @package App\Rules
 */
class NationalCode implements Rule
{

    /**
     * NationalCode constructor.
     */
    public function __construct()
    {
        //
    }

    /**
     * @param string $attribute
     * @param mixed $nationalCode
     * @return bool
     */
    public function passes($attribute,$nationalCode): bool
    {
        if(mb_strlen($nationalCode) == 10) {
            $nationalCode = Helper::convertToLatinNumbers($nationalCode);
            if(is_numeric($nationalCode)) {
                $totalNumbers = 0;
                for($nC = 0, $nC2 = 10; $nC <= 8; $nC++, $nC2--) {
                    $totalNumbers += $nationalCode[$nC] * $nC2;
                }

                $remaining = $totalNumbers % 11;
                if($remaining < 2) {
                    return $nationalCode[9] == $remaining;
                }

                return $nationalCode[9] == 11 - $remaining;
            }
        }

        return false;
    }

    /**
     * @return array|string
     */
    public function message(): array|string
    {
        return 'شماره ملی وارد شده صحیح نیست!';
    }

}
