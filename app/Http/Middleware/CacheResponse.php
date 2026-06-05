<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

/**
 * Class CacheResponse
 * @package App\Http\Middleware
 * December 23, 2023
 */
class CacheResponse
{

    /**
     * @param $request
     * @param Closure $next
     * @param int $ttl
     * @return mixed
     * December 23, 2023
     */
    public function handle($request, Closure $next, $ttl = 1440): mixed
    {
        if (auth()->user() != null || $request->isMethod('post'))
            return $next($request);

        $params = $request->query();
        unset($params['_method']);
        ksort($params);
        $key = md5(url()->current() . '?' . http_build_query($params));
        if ($request->get('_method') == 'purge')
            Cache::forget($key);
        if (Cache::has($key)) {
            $cache = Cache::get($key);
            $response = response($cache['content']);
            $response->header('X-Proxy-Cache', 'HIT');
        } else {
            $response = $next($request);
            if (!empty($response->content()))
                Cache::put($key, ['content' => $response->content()], $ttl);
            $response->header('X-Proxy-Cache', 'MISS');
        }

        return $response;
    }

}
