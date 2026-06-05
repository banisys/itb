<?php

namespace App\Lib\Traits;

use App\Models\UrlMeta;
use Illuminate\Support\Facades\Cache;

/**
 * Trait GetUrlMetaTrait
 * @package App\Lib\Traits
 */
trait GetUrlMetaTrait
{

    /**
     * @param $type
     * @param null $category_id
     * @param null $brand_id
     * @param null $guaranty_id
     * @return mixed
     */
    public function getUrlMeta($type, $category_id = null, $brand_id = null, $guaranty_id = null): mixed
    {
        // urlmeta:type:category_id:brand_id:guaranty_id
        $cacheKey = 'urlmeta:' . $type . ':' . $category_id . ':' . $brand_id . ':' . $guaranty_id;


        // check cache state
        $this->checkCacheState($cacheKey);


        return Cache::remember($cacheKey, 900, function () use ($type, $category_id, $brand_id, $guaranty_id) {
            return UrlMeta::select(['id', 'url', 'category_id', 'brand_id', 'guaranty_id', 'type',
                'page_title', 'meta_keywords', 'meta_description', 'description_top', 'description_bottom'])
                ->where('type', $type)
                ->where(function ($query) use ($category_id) {
                    if ($category_id !== null) {
                        $query->where('category_id', $category_id);
                    }
                })
                ->where(function ($query) use ($brand_id) {
                    if ($brand_id !== null) {
                        $query->where('brand_id', $brand_id);
                    }
                })
                ->where(function ($query) use ($guaranty_id) {
                    if ($guaranty_id !== null) {
                        $query->where('guaranty_id', $guaranty_id);
                    }
                })
                ->first();
        });
    }

}
