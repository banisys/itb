<?php

namespace App\Listeners;

use App\Models\SmsLog;

/**
 * Class SmsListener
 * @package App\Listeners
 */
class SmsListener
{

    /**
     * @param $event
     */
    public function handle($event): void
    {
       SmsLog::create($event->log);
    }

}
