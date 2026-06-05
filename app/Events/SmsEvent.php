<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

/**
 * Class SmsEvent
 * @package App\Events
 */
class SmsEvent
{

    use Dispatchable;
    public array $log;

    /**
     * Event constructor.
     * @param array $log
     */
    public function __construct(array $log = [])
    {
        $this->log = $log;
    }

}
