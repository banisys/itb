<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;

/**
 * Class CheckForceLogout
 * @package App\Http\Middleware
 */
class CheckForceLogout
{
    /**
     * @param $request
     * @param Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $user = $request->user();

        if ($user->force_logout == 1) {
            $user->force_logout = 0;
            $user->timestamps = false;
            $user->save();
            Auth::logout();

            return redirect(route('login'));
        }

        return $next($request);
    }

}
