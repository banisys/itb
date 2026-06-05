<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Support\Facades\Route;

/**
 * Class CheckLockDashboard
 * @package App\Http\Middleware
 */
class CheckLockDashboard
{
    /**
     * @param $request
     * @param Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next): mixed
    {
        $lock_dashboard = Setting::get('lock.dashboard', 0);
        if ($lock_dashboard) {
            $user = $request->user();
            $route = Route::current();

            $group = 'guest';
            if ($user) {
                $group = $user->group;

                if ($route->getName() != $group . '.logout') {
                    if ($user->id !== 1) {
                        abort(504);
                    }
                }
            } else {
                abort(504);
            }

        }

        return $next($request);
    }
}
