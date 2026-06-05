<?php

namespace App\Lib\Traits;

use App\Models\Seller;
use Illuminate\Support\Facades\Cache;

/**
 * Trait GetActiveSellersCountTrait
 * @package App\Lib\Traits
 */
trait GetActiveSellersCountTrait
{

    /**
     * @return mixed
     */
    public function GetActiveSellersCount(): mixed
    {
        $cacheKey = 'active-sellers-count';

        // check cache state
        //$this->checkCacheState($cacheKey);

        return Cache::remember($cacheKey, 900, function () {
            return Seller::where('status', 'a')
                ->whereNotNull('alias')
                ->count();
        });
    }

}
