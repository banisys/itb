<?php

namespace App\Listeners;

use App\Events\SellerProductEvent;
use App\Events\UserEvent;
use Carbon\Carbon;
use Illuminate\Events\Dispatcher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class UserEventSubscriber
{

    /**
     * Handle user login events.
     */
    public function onUserLogin($event): void
    {
        $request = Request::capture();
        $user = $event->user;

        $user->lastlogin_at = Carbon::now();
        $user->ip = $request->getClientIp();
        $user->force_logout = 0;
        $user->timestamps = false;
        $user->save();

        // event
        event(new UserEvent($user, 'login'));
    }

    /**
     * Handle user logout events.
     */
    public function onUserLogout($event): void
    {
        $user = $event->user;

        $user->lastlogout_at = Carbon::now();
        $user->timestamps = false;
        $user->save();

        // event
        event(new UserEvent($user, 'logout'));
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param Dispatcher $events
     */
    public function subscribe(Dispatcher $events): void
    {
        $events->listen(
            'Illuminate\Auth\Events\Login',
            'App\Listeners\UserEventSubscriber@onUserLogin'
        );

        $events->listen(
            'Illuminate\Auth\Events\Logout',
            'App\Listeners\UserEventSubscriber@onUserLogout'
        );
    }
}
