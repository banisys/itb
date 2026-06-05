<?php

namespace App\Http\Controllers\Api\V1\Site;

use App\Models\Category;
use App\Http\Controllers\SiteController;
use App\Models\SliderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;

/**
 * Class HomeController
 * @package App\Http\Controllers
 */
class HomeController extends SiteController
{

    /**
     * @return JsonResponse
     */
    public function slider(): JsonResponse
    {
        $direction = Config::get('app.debug') ? 'https://www.itbazar.com/storage/' : URL::to('/') . '/storage/';
        $now = now()->format('Y-m-d H:i:s');

        $arr = SliderService::select([
            'content',
            'start_at',
            'end_at'
        ])
            ->where('start_at', '<=', $now)
            ->where('end_at', '>=', $now)
            ->get()
            ->pluck('content')
            ->toArray();

        foreach ($arr as $key => $item) {
            $arr[$key] = array_merge($item, ['direction' => $direction]);
        }

        shuffle($arr);

        return response()->json(['data' => $arr], 200);
    }

    /**
     * @return Response
     */
    public function category(): Response
    {
        //<==== check <== cache ??
        $cache_key = 'api-categories';
        // check cache state
        $this->checkCacheState($cache_key);
        return response
        ([
            'data' => Cache::remember($cache_key, 900, function () {
                return Category::select('id', 'slug', 'name', 'parent_id', 'icon')->
                whereNull('parent_id')->
                where('status', 'p')->
                orderBy('ordering', 'asc')->
                get();
            })
        ], 200);
    }

}
