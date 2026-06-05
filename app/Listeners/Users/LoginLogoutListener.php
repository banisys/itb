<?php

namespace App\Listeners\Users;

use App\Events\UserLogEvent;
use App\Models\ActivityLog;
use Illuminate\Auth\Events\Login;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Class LoginLogoutListener
 * @package App\Listeners\Users
 * January 08, 2024
 */
class LoginLogoutListener
{

    /**
     * @param UserLogEvent $event
     * January 08, 2024
     */
    public function handle(UserLogEvent $event)
    {
        $get_class = function ($object) {
            return Str::lower(str_replace(['App\\Models\\'], [''], get_class($object)));
        };

        ActivityLog::create([
            'log_name' => 'user',
            'description' => $event->action,
            'subject_type' => $get_class($event->subject),
            'event' => $event->action,
            'subject_id' => $event->subject?->id,
            'causer_type' => $get_class($event->causer),
            'causer_id' => $event->causer?->id,
            'properties' => $event->properties,
        ]);
    }

}
