<?php

namespace App\Models;

use App\Helpers\Helper;
use Carbon\Carbon;
use Morilog\Jalali\CalendarUtils;

class LastModified
{

    private static ?Carbon $updatedAt = null;

    /**
     * @param $updatedAt
     * @return void
     */
    public static function set($updatedAt): void
    {
        if($updatedAt instanceof Carbon){
            self::$updatedAt = $updatedAt;
        }else{
            self::$updatedAt = CalendarUtils::createCarbonFromFormat('Y/m/d H:i:s',$updatedAt);
        }
    }

    /**
     * @return Carbon|null
     */
    public static function get(): ?Carbon
    {
        return self::$updatedAt;
    }
}
