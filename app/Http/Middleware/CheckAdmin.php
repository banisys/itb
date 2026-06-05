<?php

namespace App\Http\Middleware;

use App\Helpers\Helper;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

class CheckAdmin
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
            case 2:
            case 3:
                return redirect('/' . $group);
                break;
            default:
                $route = Route::current();
                /*
                if ($route->getName() !== 'admin.logout') {
                    $security_login = Session::get('security_login', null);
                    if ($security_login !== 'nfT43#!sfcgteufh6(s-_s))s') {
                        return redirect('/admin/logout');
                    }
                }*/

                break;
        }


        return $next($request);
    }

}
