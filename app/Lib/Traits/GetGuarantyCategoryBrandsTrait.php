<?php

namespace App\Lib\Traits;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Trait GetGuarantyCategoryBrandsTrait
 * @package App\Lib\Traits
 */
trait GetGuarantyCategoryBrandsTrait
{

    /**
     * @param $guaranty_id
     * @return mixed
     */
    public function getGuarantyCategoryBrands($guaranty_id): mixed
    {
        $cacheKey = 'guaranty-category-brands-' . $guaranty_id;


        // check cache state
        $this->checkCacheState($cacheKey);


        $category_brands = Cache::remember($cacheKey, 900, function () use ($guaranty_id) {
            /**
             *
            - SELECT P.category_id, P.brand_id,
            - C.name AS subcategory, C1.name AS parent1, C2.name AS parent2, B.page_title AS brand,

            - (SELECT COUNT(*) FROM wp_api_prices AS res1 LEFT JOIN wp_api_products AS res2 ON res2.id = res1.product_id
            - WHERE res1.`status` = 'p' AND res1.updated_at >= '2020-09-05 00:00:00' AND res2.category_id = P.category_id AND
            - res2.brand_id = P.brand_id) AS prices_count

            - FROM wp_api_products As P

            - LEFT JOIN wp_api_categories AS C ON C.id = P.category_id
            - LEFT JOIN wp_api_categories AS C1 ON C1.id = C.parent_id
            - LEFT JOIN wp_api_categories AS C2 ON C2.id = C1.parent_id
            - LEFT JOIN wp_api_brands AS B ON B.id = P.brand_id

            - WHERE EXISTS (SELECT id FROM wp_api_prices WHERE product_id = P.id AND guaranty_id = 7)
            - GROUP BY P.category_id, P.brand_id
            - ORDER BY prices_count DESC
             */

            $date = now();
            $date->subSeconds(15 * 24 * 60 * 60);

            $items = DB::table('api_products')
                ->select(['category_id', 'brand_id', 'C.name AS subcategory', 'C1.name AS parent1', 'C2.name AS parent2',
                    'B.page_title AS brand', 'C1.id AS parent1_id', 'C2.id AS parent2_id', 'C1.icon AS parent1_icon',
                    'C2.icon AS parent2_icon',
                    DB::raw("(SELECT COUNT(*) FROM wp_api_prices AS res1 LEFT JOIN wp_api_products AS res2 ON res2.id = res1.product_id
                        WHERE res1.`status` = 'p' AND res1.updated_at >= '" . $date->format('Y-m-d H:i:s') . "' AND
                        res2.category_id = wp_api_products.category_id AND res2.brand_id = wp_api_products.brand_id) AS prices_count")])
                ->leftJoin('api_categories AS C', 'C.id', '=', 'api_products.category_id')
                ->leftJoin('api_categories AS C1', 'C1.id', '=', 'C.parent_id')
                ->leftJoin('api_categories AS C2', 'C2.id', '=', 'C1.parent_id')
                ->leftJoin('api_brands AS B', 'B.id', '=', 'api_products.brand_id')
                ->whereExists(function ($query) use ($guaranty_id) {
                    $query
                        ->select('id')
                        ->from('api_prices')
                        ->whereRaw('product_id = wp_api_products.id')
                        ->where('guaranty_id', $guaranty_id);
                })
                ->groupBy(['api_products.category_id', 'api_products.brand_id'])
                ->orderBy('prices_count', 'desc')
                ->get();

            $result = [];
            foreach ($items as $i => $item) {
                if ($item->parent2_id) {
                    $index = 2;
                } else {
                    $index = 1;
                }
                $key = 'parent' . $index . '_id';
                $name = 'parent' . $index;
                $icon = 'parent' . $index . '_icon';;

                $brand = new \stdClass();
                $brand->id = $item->brand_id;
                $brand->name = $item->brand;
                $brand->category_name = $item->subcategory;
                $brand->link = '';



                if (isset($result[$item->{$key}])) {
                    $category = $result[$item->{$key}];
                } else {
                    $category = new \stdClass();
                    $category->id = $item->{$key};
                    $category->name = $item->{$name};
                    $category->icon = $item->{$icon};

                    $result[$item->{$key}] = $category;
                }

                $category->brands[] = $brand;

                if ($item->prices_count && count($category->brands) <= 5) {
                    $brand->link = route('site.category.brand.products', ['category_id' => $item->category_id,
                        'brand_id' => $item->brand_id]);
                }
            }

            //dd($result);


            return $result;
        });

        //dd($category_brands);


        return $category_brands;
    }

}
