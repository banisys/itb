<?php

namespace App\Lib\Traits;

use App\Models\Product;
use Illuminate\Support\Facades\Cache;

/**
 * Trait GetNewProductsTrait
 * @package App\Lib\Traits
 */
trait GetNewProductsTrait
{

    /**
     * @param null $category_id
     * @return mixed
     */
    public function getNewProducts($category_id = null, $brand_id = null): mixed
    {
        $cacheKey = 'new-products-category:' . $category_id . $brand_id;


        // check cache state
        $this->checkCacheState($cacheKey);


        return Cache::remember($cacheKey, 900, function () use ($category_id, $brand_id) {
            $category = $this->getCategory($category_id);

            $count = 20;

            $query = function () use ($brand_id) {
                return Product::select('id', 'name', 'title')
                    ->with([
                        'image' => function ($query) {
                            $query->select('id', 'fileable_id', 'fileable_type', 'path');
                        }
                    ])
                    ->orderBy('created_at', 'desc')
//                    ->where('visible', 1)
                    ->where('status', 'p')
                    ->when($brand_id, function ($query, $brand_id) {
                        $query->where('brand_id', $brand_id);
                    });
            };


            // if category not set then get from all products
            if (!$category) {
                return $query()
                    ->take($count)
                    ->get();
            }

            $products = $query()
                ->where('category_id', $category->id)
                ->take($count)
                ->get();

            $remain = $count - $products->count();

            if (!$remain) {
                return $products;
            }


            $temp = $query()
                ->whereHas('category', function ($query) use ($category) {
                    $query
                        ->where('parent_id', $category->id);
                })
                ->take($remain)
                ->get();

            $products = $products->merge($temp);

            $remain = $count - $products->count();

            if (!$remain) {
                return $products;
            }


            $temp = $query()
                ->whereHas('category', function ($query) use ($category) {
                    if ($category->parent) {
                        $query
                            ->where('parent_id', $category->parent->id);
                    }
                })
                ->take($remain)
                ->get();

            $products = $products->merge($temp);
            $remain = $count - $products->count();
            if (!$remain) {
                return $products;
            }


            return $products;
        });
    }

}
