<?php

namespace App\Lib\Traits;

/**
 * Trait ModelScopePublishedTrait
 * @package App\Lib\Traits
 * November 20, 2023
 */
trait ModelScopePublishedTrait
{

    /**
     * @param $query
     * @return mixed
     * November 20, 2023
     */
    public function scopePublished($query): mixed
    {
        return $query->where('status', 'p');
    }

}
