<?php

namespace App\Lib\Traits;

use App\Models\Guaranty;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Trait GetProductGuarantiesTrait
 * @package App\Lib\Traits
 */
trait GetProductGuarantiesTrait
{

    /**
     * @param $product_id
     * @param int $count
     * @return mixed
     */
    public function getProductGuaranties($product_id, $count = 3): mixed
    {
        $cacheKey = 'product-guaranties-' . $product_id;

        // check cache state
        $this->checkCacheState($cacheKey);

        return Cache::remember($cacheKey, 900, function () use ($product_id, $count) {
            return Guaranty::select(['id', 'name', 'alias', DB::raw('(SELECT COUNT(*) FROM wp_api_prices WHERE status = \'p\' AND guaranty_id = wp_api_guaranties.id) AS count')])
                ->whereHas('prices', function ($query) use ($product_id) {
                    $query->where('product_id', $product_id);
                })
                ->orderBy('count', 'desc')
                ->take($count)
                ->get();
        });
    }

}
