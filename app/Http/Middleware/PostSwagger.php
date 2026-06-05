<?php

namespace App\Http\Middleware;

use App\Models\Swagger;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * Class PostSwagger
 * @package App\Http\Middleware
 * January 13, 2024
 */
class PostSwagger
{

    /**
     * @param Request $request
     * @param Closure $next
     * @return mixed
     * October 31, 2023
     */
    public function handle(Request $request, Closure $next): mixed
    {
        if ($user = auth('sanctum')->user()) {
            if ($user->can('access', Swagger::class)) {
                return $next($request);
            }
        }

        abort(403);
    }

}