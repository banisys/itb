<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class Setting extends Model
{

    protected $table = 'api_settings';
    protected $fillable = [
        'name', 'label', 'description',
        'type', 'value', 'values', 'status'
    ];

    /**
     * @param $key
     * @param null $default
     * @return null
     */
    public static function get($key, $default = null)
    {
        $cacheKey = 'setting';

        $data = Cache::remember($cacheKey, 900, function () {
            $data = DB::table('api_settings')
                ->select('id', 'name', 'value')
                ->take(100)
                ->get();

            $temp = [];
            foreach ($data as $i => $setting) {
                $temp[$setting->name] = $setting;
            }

            return $temp;
        });


        if (!isset($data[$key]) || empty($data[$key]->value)) {
            return $default;
        }


        return $data[$key]->value;
    }

}
