<?php

namespace App\Lib\Traits;

use App\Models\Category;
use Illuminate\Support\Facades\Cache;

/**
 * Trait GetBreadCrumbTrait
 * @package App\Lib\Traits
 */
trait GetBreadCrumbTrait
{

    /**
     * @return array[]
     */
    public function getBreadCrumb(): array
    {
        return [
            'items' => [],
        ];
    }

    private function getBreadcrumbCategories($parent_id = null)
    {
        $cacheKey = 'breadcrumb-categories:' . $parent_id;

        // check cache state
        //$this->checkCacheState($cacheKey);

        return Cache::remember($cacheKey, 900, function () use ($parent_id) {
            return Category::select(['id', 'name'])
                ->where('parent_id', $parent_id)
                ->orderBy('name', 'asc')
                ->get();
        });
    }

}
