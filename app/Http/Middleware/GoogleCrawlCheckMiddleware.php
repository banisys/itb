<?php

namespace App\Http\Middleware;

use App\Models\LastModified;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class GoogleCrawlCheckMiddleware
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
        $response = $next($request);

        // if bot then logic of Last-Modified and If-Modified-Since
        if (true === $this->shouldCheckIfModifiedSince($request)) {
            if ($last_modified = LastModified::get()) {
                $response->header('Last-Modified', $last_modified->toRfc7231String());
            }
            if ($last_modified) {
                if ($if_modified_since = $request->header('If-Modified-Since')) {
                    $if_modified_since = Carbon::createFromTimeString($if_modified_since, 'GMT');
                    if ($last_modified->lessThanOrEqualTo($if_modified_since)) {
                        abort(304);
                    }
                }
            }
        }

        // return normal
        return $response;
    }

    /**
     * @param Request $request
     * @return bool
     */
    private function shouldCheckIfModifiedSince(Request $request): bool
    {
        $is_get = strtoupper($request->getMethod()) == 'GET';
        $is_html = !$request->wantsJson();
        $is_bot = $this->is_bot($request);

        return $is_get && $is_html && $is_bot;
    }

    /**
     * @param Request $request
     * @return bool
     */
    private function is_bot(Request $request): bool
    {
        $bots_list = ['googlebot', 'yandexbot', 'bingbot', 'prefetch-proxy'];
        foreach ($bots_list as $bots_keyword) {
            if (false !== stripos(strtolower($request->userAgent()), $bots_keyword)) {
                return true;
            }
        }

        return false;
    }

}
