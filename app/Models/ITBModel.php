<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Morilog\Jalali\CalendarUtils;

class ITBModel extends Model
{
    /**
     * @return mixed
     */
    public function getCreatedAtFaAttribute(): mixed
    {
        return CalendarUtils::strftime('Y/m/d H:i:s', strtotime($this->attributes['created_at']));
    }

    /**
     * @return mixed
     */
    public function getUpdatedAtFaAttribute(): mixed
    {
        return CalendarUtils::strftime('Y/m/d H:i:s', strtotime($this->attributes['updated_at']));
    }
}
