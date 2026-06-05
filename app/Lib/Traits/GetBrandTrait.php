<?php

namespace App\Lib\Traits;

use App\Models\Brand;
use Illuminate\Support\Facades\Cache;

/**
 * Trait GetBrandTrait
 * @package App\Lib\Traits
 */
trait GetBrandTrait
{

    /**
     * @param $brand_id
     * @return mixed
     */
    public function getBrand($brand_id): mixed
    {
        $cacheKey = 'brand-'. $brand_id;


        // check cache state
        $this->checkCacheState($cacheKey);


        return Cache::remember($cacheKey, 900, function () use ($brand_id) {
            return Brand::select(['id', 'name', 'alias', 'page_title', 'meta_keywords', 'meta_description',
                    'description'])
                ->where('id', $brand_id)
                ->first();
        });
    }

}
