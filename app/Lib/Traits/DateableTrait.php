<?php

namespace App\Lib\Traits;

use App\Helpers\Helper;

/**
 * Trait DateableTrait
 * @package App\Lib\Traits
 */
trait DateableTrait
{

    public function getCreatedAtFaAttribute(): ?string
    {
        if (!isset($this->attributes['created_at'])) {
            return '';
        }

        return Helper::toJalali($this->attributes['created_at']);
    }

}
