<?php

namespace App\Lib\Traits;


/**
 * Trait ModelDateEnTrait
 * @package App\Lib\Traits
 * November 11, 2023
 */
trait ModelDateEnTrait
{

    /**
     * @return mixed
     * November 11, 2023
     */
    public function getStartAtEnAttribute(): mixed
    {
        return $this->attributes['start_at'];
    }

    /**
     * @return mixed
     * November 11, 2023
     */
    public function getEndAtEnAttribute(): mixed
    {
        return $this->attributes['end_at'];
    }

}
