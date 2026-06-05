<?php

namespace App\Listeners;

use App\Events\Event;
use App\Models\UserAction;
use Illuminate\Support\Facades\Auth;

class CreateUserAction
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * @param Event $event
     */
    public function handle(Event $event): void
    {
        $user = Auth::user();
        if ($user && $user->group === 'admin' && $event->action) {
            UserAction::create([
                'user_id'      => $user->id,
                'action'       => $event->action,
                'actionable_type' => strtolower(explode('\\', get_class($event->model))[2]),
                'actionable_id'    => $event->model->id
            ]);
        }
    }

}
