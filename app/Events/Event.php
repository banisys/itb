<?php

namespace App\Events;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;

class Event
{

    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $model;
    public $action;

    /**
     * Event constructor.
     * @param Model $model
     * @param string $action
     */
    public function __construct(Model $model, string $action = '')
    {
        $this->model = $model;
        $this->action = $action;
    }

    /**
     * @return PrivateChannel
     */
    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('channel-name');
    }

}
