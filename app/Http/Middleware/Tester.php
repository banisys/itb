<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Tester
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

        if (!$user || $user->id != 2) {
            if($request->wantsJson()) {
                return response()->json(['message' => 'به این قسمت دسترسی ندارید!'], 403);
            }

            return redirect('/');
        }

        return $next($request);
    }
}
