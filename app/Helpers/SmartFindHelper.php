<?php


namespace App\Helpers;


class SmartFindHelper
{

    /**
     * @param $str
     * @return string
     */
    public static function addPlus($str): string
    {
        $str = trim($str);
        $strs = explode(' ', $str);
        foreach ($strs as $i => $item) {
            if ($item === '' || $item === ' ') {
                unset($strs[$i]);
            }
        }
        $result = join(' +', $strs);
        $result = trim($result);
        return '+' . $result;
    }

    /**
     * @param $fields
     * @param $cnt
     * @return mixed
     */
    public static function makeBoolean($fields, $cnt = 5): mixed
    {
        $options = ['-', '+'];

        foreach ($fields as $i => &$field) {
            $value = trim($field['value']);
            $temp = explode(' ', $value);
            foreach ($temp as $j => $item) {
                $temp[$j] = trim($item);
            }

            $strs = [];
            foreach ($temp as $j => $item) {
                if ($temp[$j] !== '' && $j < $cnt) {
                    $strs[] = $temp[$j];
                }
            }

            $field['value'] = [];
            $len = count($strs);
            $cnt = pow(2, $len);

            for ($k = 1; $k < $cnt; $k++) {
                $bin = sprintf("%0" . $len . "d", decbin($k));
                $bin = str_split($bin);

                $temp = '';
                if ($field['key'] === 'website') {
                    $temp = $strs[0];
                } else {
                    foreach ($bin as $l => $opt) {
                        $temp .= $options[$opt] . $strs[$l] . ' ';
                    }
                }


                $field['value'][] = $temp;
            }
        }

        return $fields;
    }

    /**
     * @param $store_name
     * @return array|string|string[]
     */
    public static function cleanStoreName($store_name): array|string
    {
        return str_replace(['ــ', 'شرکت', 'فروشگاه'], ['', '', ''], $store_name);
    }

    /**
     * @param $product_name
     * @return array|string
     */
    public static function cleanProductName($product_name): array|string
    {
        return str_replace(['ــ', '-', '.'], ['', ' ', ''], $product_name);
    }

    /**
     * @param $tel
     * @return array|string|string[]
     */
    public static function cleanTel($tel): array|string
    {
        return str_replace(['-'], [' '], $tel);
    }

    /**
     * @param $email
     * @return array|string|string[]
     */
    public static function cleanEmail($email): array|string
    {
        $email = strtolower($email);
        return str_replace(['www.', '.com', '.ir', '.org', '.co.uk', '@'], ['', '', '', '', '', ' '], $email);
    }

    /**
     * @param $url
     * @return array|string|string[]
     */
    public static function cleanUrl($url): array|string
    {
        $url = strtolower($url);
        return str_replace(['https://', 'http://', 'www.'], ['', '', ''], $url);
    }

    /**
     * @param $address
     * @return array|string|string[]
     */
    public static function cleanAddress($address): array|string
    {
        return str_replace(['ــ', '-', ',', '،', 'خیابان', 'کوچه'], ['', '', '', '', ''], $address);
    }

    /**
     * @param $name
     * @return array|string|string[]
     */
    public static function cleanName($name): array|string
    {
        return str_replace(['ــ'], [''], $name);
    }

}
