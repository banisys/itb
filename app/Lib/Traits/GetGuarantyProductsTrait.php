<?php

namespace App\Lib\Traits;

use App\Models\Product;
use Illuminate\Support\Facades\Cache;

/**
 * Trait GetGuarantyProductsTrait
 * @package App\Lib\Traits
 */
trait GetGuarantyProductsTrait
{

    /**
     * @param $guaranty_id
     * @return mixed
     */
    public function getGuarantyProducts($guaranty_id): mixed
    {
        $cacheKey = 'guaranty-products-' . $guaranty_id;


        // check cache state
        $this->checkCacheState($cacheKey);


        return Cache::remember($cacheKey, 900, function () use ($guaranty_id) {
            return Product::select('id', 'name', 'title')
                ->with([
                    'image' => function ($query) {
                        $query->select('id', 'fileable_id', 'fileable_type', 'path');
                    }
                ])
                ->orderBy('clicks', 'desc')
                ->where('status', 'p')
                ->whereHas('prices', function ($query) use ($guaranty_id) {
                    $query
                        ->where('status', 'p')
                        ->where('guaranty_id', $guaranty_id);
                })
                ->take(20)
                ->get();
        });
    }

}
