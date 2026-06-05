<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Class BearerToken
 * @package App\Http\Middleware
 */
class BearerToken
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
        $token = 'AyT!B@zAV0ip5tred43rong-!-uhPard';
        if ($request->header('Authorization') == 'Bearer ' . $token) {
            return $next($request);
        }

        return response()->json(['message' => 'دسترسی غیر مجاز!'], 403);
    }

}
