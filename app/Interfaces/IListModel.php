<?php

namespace App\Interfaces;

/**
 * hadi
 * April 24, 2024
 * 12:50
 */
interface IListModel
{

    /**
     * @param $filter
     * @param $filters
     * @return bool
     *
     * hadi
     * April 24, 2024
     * 12:49
     */
    public static function hasFilter($filter, $filters): bool;

    /**
     * @param $query
     * @param $column
     * @param $value
     * @return mixed
     *
     * hadi
     * April 24, 2024
     * 12:49
     */
    public function scopeFilter($query, $column, $value): mixed;

}