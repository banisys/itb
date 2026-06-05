<?php

namespace App\Lib\Traits;

/**
 * hadi
 * April 17, 2024
 * 16:18
 */
trait ModelFilterTrait
{

    /**
     * @param $filter
     * @param $filters
     * @return bool
     *
     * hadi
     * April 17, 2024
     * 16:03
     */
    public static function hasFilter($filter, $filters): bool
    {
        return array_key_exists($filter, self::$$filters);
    }

    /**
     * @param $query
     * @param $column
     * @param $value
     * @return mixed
     *
     * hadi
     * April 17, 2024
     * 16:17
     */
    public function scopeFilter($query, $column, $value): mixed
    {
        return $query->where($column, $value);
    }

}