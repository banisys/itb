<?php

namespace App\Lib\Traits;

use App\Models\Category;
use Illuminate\Support\Facades\Cache;

/**
 * Trait GetCategoryTrait
 * @package App\Lib\Traits
 */
trait GetCategoryTrait
{

    public function getCategory($category_id): mixed
    {
        $cacheKey = 'category-' . $category_id;

        $this->checkCacheState($cacheKey);

        $category = Cache::remember($cacheKey, 900, function () use ($category_id) {
            $category = Category::select('id', 'name', 'alias', 'page_title', 'meta_keywords', 'meta_description',
                'description', '_lft', '_rgt', 'parent_id', 'nickname_1')
                ->with([
                    'parent' => function ($query) {
                        $query->select('id', 'name', 'alias', 'page_title', 'meta_keywords', 'meta_description',
                            'description', '_lft', '_rgt', 'parent_id');
                    },
                    'faqs' => function ($query) {
                        $query->select('id', 'product_id', 'category_id', 'answer', 'question');
                    },
                ])
                ->withCount('children')
                ->where('id', $category_id)
                ->where('status', 'p')
                ->first();

            if ($category) {
                // محاسبه‌ی عمق (layer)
                $category->layer = $category->ancestors()->count();
            }

            return $category;
        });

        return $category;
    }



}
