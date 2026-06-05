<?php

namespace App\Lib\Traits;

use App\Helpers\Helper;
use Illuminate\Support\Facades\Cache;

/**
 * Trait GetRelatedProductsTrait
 * @package App\Lib\Traits
 */
trait GetRelatedProductsTrait
{

    /**
     * @param $product_id
     * @return mixed
     */
    public function getRelatedProducts($product_id): mixed
    {
        $cacheKey = 'related-products:' . $product_id;

        // check cache state
        $this->checkCacheState($cacheKey);

        return Cache::remember($cacheKey, 900, function () use ($product_id) {
            $product = $this->getProduct($product_id);

            return Helper::getProductRelatedProducts($product);
        });
    }

}
