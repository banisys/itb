<?php

namespace App\Lib\Traits;

/**
 * Trait ModelScopeSearchIdTrait
 * @package App\Lib\Traits
 * October 30, 2023
 */
trait ModelScopeSearchIdTrait
{

    /**
     * @param $query
     * @param $q
     * @return mixed
     * October 30, 2023
     */
    public function scopeSearchId($query, $q): mixed
    {
        if (null !== $q && 0 === stripos($q, 'id:')) {
            $query->where('id', trim(substr($q, 3)));
        }

        return $query;
    }

}