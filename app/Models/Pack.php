<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;

class Pack
{

    use Notifiable;

    public $chunks;
    public $channel;

    /**
     * Pack constructor.
     * @param $collection
     * @param $channel
     * @param int $count
     */
    public function __construct($collection, $channel,int $count = 200)
    {
        $this->chunks = $collection->chunk($count);
        $this->channel = $channel;
    }

}
