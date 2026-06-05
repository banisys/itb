<?php

namespace App\Listeners;

use App\Models\CrmRecently;
use App\Events\Event;
use Illuminate\Support\Facades\Auth;

class CreateCrmRecently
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
        if ($user && $user->group === 'admin') {
            CrmRecently::create([
                'store_id'       => $event->model->id,
                'admin_id'       => $user->id,
            ]);
        }
    }

}
