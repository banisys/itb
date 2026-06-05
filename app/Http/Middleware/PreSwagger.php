<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * Class PreSwagger
 * @package App\Http\Middleware
 * January 13, 2024
 */
class PreSwagger
{

    /**
     * @param Request $request
     * @param Closure $next
     * @return mixed
     * October 31, 2023
     */
    public function handle(Request $request, Closure $next): mixed
    {
        $token = $request->cookie('token');
        $request->headers->set('Authorization', 'Bearer ' . $token);

        return $next($request);
    }

}