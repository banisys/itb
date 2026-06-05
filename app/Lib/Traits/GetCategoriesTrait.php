<?php

namespace App\Lib\Traits;

use App\Models\Category;
use Illuminate\Support\Facades\Cache;

/**
 * Trait GetCategoriesTrait
 * @package App\Lib\Traits
 */
trait GetCategoriesTrait
{

    /**
     * @return mixed
     */
    public function getCategories(): mixed
    {
        $cacheKey = 'categories';


        // check cache state
        //$this->checkCacheState($cacheKey);


        return Cache::rememberForever($cacheKey, function () {
            return Category::select('id', 'slug', 'name', 'parent_id', '_lft', '_rgt', 'icon')
                ->where('status', 'p')
                ->orderBy('ordering', 'asc')
                ->get()
                ->toTree();
        });
    }


}
