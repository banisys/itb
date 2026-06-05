<?php

namespace App\Events;

/**
 * Class PageSpeedLogEvent
 * @package App\Events
 */
class PageSpeedLogEvent
{

    public string $page;

    /**
     * PageSpeedLogEvent constructor.
     * @param string $page
     */
    public function __construct(string $page)
    {
        $this->page = $page;
    }

}
