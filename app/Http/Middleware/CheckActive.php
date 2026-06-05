<?php

namespace App\Http\Middleware;

use App\Helpers\Helper;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class CheckActive
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next): mixed
    {
        $user = $request->user();

        if (!$user) {
            return redirect('/');
        }


        $group = $user->group;
        $route = Route::current();
        switch ($user->active) {
            case 0:
                if ($route->uri() !== $group . '/logout') {
                    abort(403, 'Access Limitation!');
                }
                break;
            case 1:
                if (in_array($user->role_id, [2, 3])) {
                    if ($user->role_id === 2) {
                        $condition = !$user->active_mobile || !$user->active_email;
                    } else {
                        $condition = !$user->active_mobile;
                    }
                    if ($condition) {
                        $user->active = 2;
                        $user->save();

                        return redirect('/' . $group . '/verify');
                    }
                }
                break;
            case 2:
                if (!in_array($route->getName(), [$group . '.verify.index', $group . '.logout', $group . '.verify', $group . '.send-code'])) {
                    return redirect('/' . $group . '/verify');
                } else {
                    return $next($request);
                }
                break;
        }


        return $next($request);
    }

}
