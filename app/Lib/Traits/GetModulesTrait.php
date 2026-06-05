<?php

namespace App\Lib\Traits;

use App\Models\Category;
use App\Helpers\ModuleHelper;
use App\Models\Page;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

/**
 * Trait GetModulesTrait
 * @package App\Lib\Traits
 */
trait GetModulesTrait
{

    /**
     * @param $cache_key
     * @param Page $page
     * @param Category|null $category
     * @param Product|null $product
     * @return array|mixed
     */
    public function getModules($cache_key, Page $page, Category $category = null, Product $product = null): mixed
    {
        //dd($cache_key);
        $cacheKey = 'modules-' . $cache_key;


        // check cache state
        $this->checkCacheState($cacheKey);


        $modules = Cache::remember($cacheKey, 900, function () use ($category, $product, $page) {

            $route = Route::current();

            //dd($page);
            return ModuleHelper::categoizeModulesByPosition($page, $route, $category, $product);
        });

        return ModuleHelper::filterModules($modules);
    }

}
