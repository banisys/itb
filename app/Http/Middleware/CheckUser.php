<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckUser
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
	    switch ($user->role_id) {
		    case 3:
			    break;
            case 2:
		    default:
                return redirect('/' . $group);
	    }


        return $next($request);
    }
}
