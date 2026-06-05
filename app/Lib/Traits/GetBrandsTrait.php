<?php

namespace App\Lib\Traits;

use App\Models\Brand;
use App\Models\Category;
use App\Models\MinPrice;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Trait GetBrandsTrait
 * @package App\Lib\Traits
 */
trait GetBrandsTrait
{

    public function getBrands($category_id)
    {
        $cacheKey = 'brands:' . $category_id;

        // check cache state
        $this->checkCacheState($cacheKey);

        // get cat ids and cache it
        $cat_ids = Cache::remember('cat-' . $category_id . '-subs', 900, function () use ($category_id) {
            $cat_ids = Category::findOrFail($category_id)->descendants->pluck('id')->toArray();
            $cat_ids[] = $category_id;

            return $cat_ids;
        });

        return Cache::remember($cacheKey, 900, function () use ($cat_ids) {
            $items = MinPrice::select(['brand_id', DB::raw('(select sum(sellers_count)) as sellers_count')])
                ->with([
                    'brand' => function ($query) {
                        $query->select(['id', 'alias', 'page_title', 'name']);
                    }
                ])
                ->whereIn('category_id', $cat_ids)
                ->where('sellers_count', '>', 0)
                ->groupBy('brand_id')
                ->orderBy('sellers_count', 'desc')
                ->get();

            foreach ($items as $item) {
                if ($item->brand) {
                    $item->id = $item->brand->id;
                    $item->alias = $item->brand->alias;
                    $item->page_title = $item->brand->page_title;
                    $item->name = $item->brand->name;
                }
            }

            return $items;
        });
    }

    /*
    /**
     * @param $category_id
     * @return mixed
     * November 20, 2023
     * @deprecated
     */
    /*public function getBrands3($category_id): mixed
    {
        $cacheKey = 'brands:' . $category_id;

        // check cache state
        $this->checkCacheState($cacheKey);

        // get cat ids and cache it
        $cat_ids = Cache::rememberForever('cat-' . $category_id . '-subs', function () use ($category_id) {
            $cat_ids = Category::findOrFail($category_id)->descendants->pluck('id')->toArray();
            $cat_ids[] = $category_id;

            return $cat_ids;
        });

        // return
        return Cache::remember($cacheKey, 900, function () use ($cat_ids) {
            $brands = Brand::select(['id', 'alias', 'page_title', 'name'])
                ->withCount([
                    'prices' => function ($query) use ($cat_ids) {
                        $query
                            ->whereHas('product', function ($query) use ($cat_ids) {
                                $query
                                    ->whereIn('category_id', $cat_ids);
                            })
                            ->published()
                            ->updated();
                    }
                ])
                ->whereHas('products', function ($query) use ($cat_ids) {
                    $query
                        ->whereIn('category_id', $cat_ids);
                })
                ->whereHas('products.prices', function ($query) {
                    $query
                        ->published()
                        ->updated();
                })
                ->get();

            return $brands->sortByDesc('prices_count', SORT_NUMERIC);
        });
    }

    /**
     * @param $category_id
     * @return mixed
     * November 20, 2023
     * @deprecated
     */
    /*public function getBrands2($category_id)
    {
        $cacheKey = 'brands:' . $category_id;

        // check cache state
        $this->checkCacheState($cacheKey);

        return Cache::remember($cacheKey, 1, function () use ($category_id) {
            $date = now();
            $date->subSeconds(15 * 24 * 60 * 60);

            $query_prices_count = "(SELECT COUNT(*) FROM wp_api_prices AS res1
                    LEFT JOIN wp_api_products AS res2 ON res2.id = res1.product_id
                    LEFT JOIN wp_api_categories AS res3 ON res3.id = res2.category_id
                    WHERE res1.`status` = 'p'
                    AND res1.updated_at >= '" . $date->format('Y-m-d H:i:s') . "'
                    AND (res3.id = " . $category_id . " OR res3.parent_id = " . $category_id . ") AND
                    res2.brand_id = wp_api_brands.id)";

            $brands = Brand::select(['id', 'alias', 'page_title', 'name', DB::raw($query_prices_count . ' AS prices_count')])
                ->whereHas('prices', function ($query) use ($date) {
                    $query
                        ->where('api_prices.status', 'p')
                        ->where('api_prices.updated_at', '>=', $date->format('Y-m-d H:i:s'));
                })
                ->whereHas('products.category', function ($query) use ($category_id) {
                    $query
                        ->where('api_categories.status', 'p')
                        ->where(function ($query) use ($category_id) {
                            $query
                                ->where('id', $category_id)
                                ->orWhere('parent_id', $category_id);
                        });
                })
                ->get();

            //dd($brands[0]);
            return $brands->sortByDesc('prices_count', SORT_NUMERIC);
        });
    }

    /**
     * @param $category_id
     * @return mixed
     *
     * @deprecated
     */
    /*public function getBrands1($category_id): mixed
    {
        $cacheKey = 'brands:' . $category_id;


        // check cache state
        $this->checkCacheState($cacheKey);


        return Cache::remember($cacheKey, 60, function () use ($category_id) {

            $category = $this->getCategory($category_id);

            $category_ids = [(int)$category_id];

            foreach ($category->descendants as $i => $cat) {
                $category_ids[] = $cat->id;
            }

            $date = now();
            $date->subSeconds(15 * 24 * 60 * 60);

            $query_prices_count = "(SELECT COUNT(*) FROM wp_api_prices AS res1
                    LEFT JOIN wp_api_products AS res2 ON res2.id = res1.product_id
                    WHERE res1.`status` = 'p' AND res1.updated_at >= '" . $date->format('Y-m-d H:i:s') .
                "' AND res2.category_id IN (" . (join(',', $category_ids)) . ") AND
                    res2.brand_id = wp_api_brands.id)";

            return DB::table('api_brands')
                ->select(['id', 'alias', 'page_title', DB::raw($query_prices_count . ' AS prices_count')])
                ->whereExists(function ($query) use ($category_ids) {
                    $query
                        ->select('id')
                        ->from('api_products')
                        ->whereRaw('brand_id = wp_api_brands.id')
                        ->whereIn('category_id', $category_ids);
                })
                ->whereRaw($query_prices_count . ' > 0')
                ->orderBy('prices_count', 'desc')
                ->get();
        });
    }*/

    /**
     * @param $categoryId
     * @return array|JsonResponse
     */
    public function getAllBrands($categoryId): JsonResponse|array
    {
        if (is_array($categoryId)) {
            $brands = DB::table('api_brand_category')
                ->whereIn('category_id', $categoryId)
                ->pluck('brand_id')
                ->toArray();
        } else {
            $brands = DB::table('api_brand_category')
                ->where('category_id', $categoryId)
                ->pluck('brand_id')
                ->toArray();
        }

        if (count($brands)) {
            $brands = Brand::whereIn('id', $brands)
                ->orderBy('page_title', 'asc')
                ->where('status', 'p')
                ->get(['id', DB::raw('page_title as name, name as name_en')]);
        }

        if (request()->ajax()) {
            return response()->json($brands, 200);
        }

        return $brands;
    }

}
