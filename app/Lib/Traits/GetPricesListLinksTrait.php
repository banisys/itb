<?php

namespace App\Lib\Traits;

use App\Models\Link;
use Illuminate\Support\Facades\Cache;

/**
 * Trait GetPricesListLinksTrait
 * @package App\Lib\Traits
 */
trait GetPricesListLinksTrait
{

    /**
     * @return mixed
     */
    public function getPricesListLinks(): mixed
    {
        $cacheKey = 'prices-list-links';


        // check cache state
        $this->checkCacheState($cacheKey);


        return Cache::remember($cacheKey, 900, function () {
            return Link::select('id', 'title', 'url')
                ->where('status', 'p')
                ->orderBy('ordering', 'asc')
                ->take(75)
                ->get();
        });
    }

}
