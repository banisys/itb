<?php

namespace App\Lib\Traits;


use App\Helpers\Helper;

/**
 * Trait AddDateToPageTitleTrait
 * @package App\Lib\Traits
 */
trait ModelDateTrait
{
    /**
     * @param $val
     */
    public function setUpdatedAtAttribute($val): void
    {
        $this->attributes['updated_at'] = Helper::toGregorian($val);
    }

    /**
     * @return string|null
     */
    public function getUpdatedAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['updated_at']);
    }

    /**
     * @param $val
     */
    public function setCreatedAtAttribute($val): void
    {
        $this->attributes['created_at'] = Helper::toGregorian($val);
    }

    /**
     * @return string|null
     */
    public function getCreatedAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['created_at']);
    }

}
