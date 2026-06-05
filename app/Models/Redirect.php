<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;

class Redirect extends Model
{

    protected $table = 'api_redirects';
    protected $fillable = ['request', 'destination', 'status_code', 'http_referer', 'request_ips'];

    public static function get($key)
    {
        $cacheKey = 'redirect';

        $data = Cache::remember($cacheKey, 900, function () {
            $data = Redirect::select('request', 'destination')->take(1000)->get();

            $temp = [];
            foreach ($data as $i => $r) {
                $temp[$r->request] = $r->destination;
            }

            return $temp;
        });

        $key = urldecode($key);

        if (isset($data[$key])) {
            return $data[$key];
        }

        return null;
    }

}
