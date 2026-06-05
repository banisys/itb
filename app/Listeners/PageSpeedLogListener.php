<?php

namespace App\Listeners;

use App\Models\PageSpeedLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

/**
 * Class PageSpeedLogListener
 * @package App\Listeners
 */
class PageSpeedLogListener
{

    /**
     * @param $event
     * @return void
     */
    public function handle($event): void
    {
        $request = Request::capture();
        $url = URL::current();

        $user_id = null;
        if (auth('sanctum')->check()) {
            $user_id = auth('sanctum')->user()->id;
        } else if (Auth::check()) {
            $user_id = Auth::user()->id;
        }

        if (!$ip = $request->getClientIp()) {
            $ip = '';
        }
        $referer = $request->server('HTTP_REFERER');
        $referer_google = Str::contains($referer, 'google.com') ? 1 : 0;
        $user_agent = $request->userAgent();
        $request_header = $request->header();
        $created_at = now()->format('Y-m-d H:i:s');

        $time = microtime(true) - LARAVEL_START;
        PageSpeedLog::create([
            'url' => $url,
            'time' => $time,
            'page' => $event->page,
            'ip' => $ip,
            'created_at' => $created_at,
            'user_id' => $user_id,
            'referer' => $referer,
            'referer_google' => $referer_google,
            'user_agent' => $user_agent,
            'request_header' => $request_header,
        ]);
    }

}
