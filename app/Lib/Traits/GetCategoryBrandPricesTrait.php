<?php

namespace App\Lib\Traits;

use App\Helpers\Helper;
use App\Models\Price;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;

/**
 * Trait GetCategoryBrandPricesTrait
 * @package App\Lib\Traits
 */
trait GetCategoryBrandPricesTrait
{

    /**
     * @param $category_id
     * @param $brand_id
     * @return mixed
     */
    public function getCategoryBrandPrices($category_id, $brand_id): mixed
    {
        $request = Request::capture();
        $route = Route::current();


        $q = $request->input('q', null);
        $sort = (int)$request->input('sort', -3);
        if (!in_array($sort, [1, -1, -2, -3])) {
            $sort = -3;
        }
        $page = (int)$request->input('page', 1);

        $uri_params = [
            'q' => $q,
            'sort' => $sort,
            'page' => $page,
        ];

        $cacheKey = 'category-brand-prices-' . URL::signedRoute($route->getName(), array_merge($route->parameters(), $uri_params));


        // check cache state
        $this->checkCacheState($cacheKey);


        // 15 days
        // category_id and parent category
        // status: p
        // min price
        // order by updated

        /**
         * SELECT product.id, product.last_price_updated_at,
         * IF(MIN(price_bot.amount) IS NULL, MIN(price_all.amount), MIN(price_bot.amount)) AS amount,
         * COUNT(DISTINCT price_all.id) AS sellers_count
         * ,IF(COUNT(DISTINCT price_all.id) = 0, 9999999999, IF(MIN(price_bot.amount) IS NULL, MIN(price_all.amount), MIN(price_bot.amount))) AS ordering
         * FROM wp_api_products AS product
         * LEFT JOIN wp_api_prices AS price_bot ON price_bot.product_id = product.id AND price_bot.status = 'p' AND price_bot.updated_at >= '2020-11-24 00:00:00' AND price_bot.last_updated_by = 'BOT'
         * LEFT JOIN wp_api_prices AS price_all ON price_all.product_id = product.id AND price_all.status = 'p' AND price_all.updated_at >= '2020-11-24 00:00:00'
         * WHERE product.status = 'p'
         * AND product.category_id IN (134)
         * GROUP BY product.id
         * ORDER BY product.last_price_updated_at DESC
         */
        $products = Cache::remember($cacheKey, $this->cachetime_price, function () use ($category_id, $brand_id, $q, $sort) {
            list($col, $dir) = Helper::prepareSort(['amount', 'last_price_updated_at', 'sellers_count'], $sort);


            $category = $this->getCategory($category_id);


            $category_ids = [(int)$category_id];
            foreach ($category->descendants as $i => $cat) {
                $category_ids[] = $cat->id;
            }


            $now = now();

            $date = now();
            $date->subDays(15);


            $sorting = DB::raw('COUNT(DISTINCT wp_price_all.id) AS sorting');
            if ($col === 'amount') {
                if ($dir === 'asc') {
                    $sorting = DB::raw("IF(COUNT(DISTINCT wp_price_all.id) = 0, 9999999999,
                        IF(MIN(wp_price_bot.amount) IS NULL, MIN(wp_price_all.amount), MIN(wp_price_bot.amount))) AS sorting");
                } else {
                    $sorting = DB::raw("IF(COUNT(DISTINCT wp_price_all.id) = 0, 0,
                        IF(MIN(wp_price_bot.amount) IS NULL, MIN(wp_price_all.amount), MIN(wp_price_bot.amount))) AS sorting");
                }
            } elseif ($col === 'last_price_updated_at') {
                if ($dir === 'asc') {
                    $sorting = DB::raw("IF(COUNT(DISTINCT wp_price_all.id) = 0, '" . $now->format('Y-m-d H:i:s') . "',
                        wp_api_products.last_price_updated_at) AS sorting");
                } else {
                    $sorting = DB::raw("IF(COUNT(DISTINCT wp_price_all.id) = 0, '0000-00-00 00:00:00',
                        wp_api_products.last_price_updated_at) AS sorting");
                }
            } elseif ($col === 'sellers_count') {
                $sorting = DB::raw('COUNT(DISTINCT wp_price_all.id) AS sorting');
            }
            $col = 'sorting';


            $products = Product::select(
                [
                    'api_products.id', 'api_products.name', 'api_products.last_price_updated_at',
                    DB::raw('IF(MIN(wp_price_bot.amount) IS NULL, MIN(wp_price_all.amount), MIN(wp_price_bot.amount)) AS amount'),
                    DB::raw('COUNT(DISTINCT wp_price_all.id) AS sellers_count'),
                    $sorting
                ])
                ->leftJoin('api_prices AS price_bot', function ($join) use ($date) {
                    $join
                        ->on('price_bot.product_id', '=', 'api_products.id')
                        ->where('price_bot.status', 'p')
                        ->where('price_bot.updated_at', '>=', $date->format('Y-m-d H:i:s'))
                        ->where('price_bot.last_updated_by', 'BOT');
                })
                ->leftJoin('api_prices AS price_all', function ($join) use ($date) {
                    $join
                        ->on('price_all.product_id', '=', 'api_products.id')
                        ->where('price_all.status', '=', 'p')
                        ->where('price_all.updated_at', '>=', $date->format('Y-m-d H:i:s'));
                })
                ->with([
                    'image' => function ($query) {
                        $query->select('id', 'fileable_id', 'fileable_type', 'path');
                    }
                ])
                ->where(function ($query) use ($q) {
                    if ($q !== null) {
                        $query
                            ->where('api_products.name', 'like', '%' . $q . '%');
                    }
                })
                ->whereHas('prices', function ($query) use ($date) {
                    $query
                        ->where('status', 'p')
                        ->where('updated_at', '>=', $date->format('Y-m-d H:i:s'));
                })
                ->where('api_products.status', 'p')
                ->where('api_products.visible', 1)
                ->whereIn('api_products.category_id', $category_ids)
                ->where('api_products.brand_id', $brand_id)
                ->groupBy(['api_products.id'])
                ->orderBy($col, $dir)
                ->paginate(20);


            return $products;
        });


        return $products;
    }

    /**
     * @param $category_id
     * @param $brand_id
     * @return mixed
     *
     * @deprecated
     */
    public function getCategoryBrandPrices1($category_id, $brand_id): mixed
    {
        $request = Request::capture();
        $route = Route::current();

        $sort = (int) $request->input('sort', -3);
        if (!in_array($sort, [1, -1, -2, -3])) {
            $sort = -3;
        }
        $q = $request->input('q', null);
        $page = (int) $request->input('page', 1);

        $uri_params = [
            'q' => $q,
            'sort' => $sort,
            'page' => $page,
        ];

        $cacheKey = 'category-brand-prices-' . URL::signedRoute($route->getName(), array_merge($route->parameters(), $uri_params));


        // check cache state
        $this->checkCacheState($cacheKey);


        // 15 days
        // category_id and parent category
        // brand_id
        // status: p
        // min price
        // order by updated

        /**
         * SELECT price.id, price.product_id, MIN(price.amount), price.`status`, price.updated_at, COUNT(id)
         * FROM wp_api_prices AS price
         * WHERE EXISTS (SELECT product.id FROM wp_api_products AS product WHERE product.id = price.product_id AND
         * product.category_id = 104 ANd product.brand_id = ?)
         * AND price.`status` = 'p'
         * AND price.updated_at >= '2020-09-06 00:00:00'
         * GROUP BY product_id
         * ORDER BY price.updated_at DESC
         */

        $prices = Cache::remember($cacheKey, $this->cachetime_price, function () use ($category_id, $brand_id, $q, $sort) {
            list($col, $dir) = Helper::prepareSort(['amount', 'updated_at', 'sellers_count'], $sort);

            $category = $this->getCategory($category_id);

            $category_ids = [(int) $category_id];
            foreach ($category->descendants as $i => $cat) {
                $category_ids[] = $cat->id;
            }


            $date = now();
            $date->subDays(15);

            $prices = Price::select(['updated_at', 'product_id',
                DB::raw('MIN(wp_api_prices.amount) AS amount, COUNT(id) AS sellers_count')])
                ->with(['product' => function ($query) {
                    $query->select(['id', 'name']);
                }])
                ->whereHas('product', function ($query) use ($category_ids, $brand_id, $q) {
                    if ($q !== null) {
                        $query
                            ->where('name', 'like', '%' . $q . '%');
                    }
                    $query
                        ->whereIn('category_id', $category_ids)
                        ->where('brand_id', $brand_id);
                })
                ->where('status', 'p')
                ->where('updated_at', '>=', $date->format('Y-m-d H:i:s'))
                ->groupBy(['product_id'])
                ->orderBy($col, $dir)
                ->paginate(20);

            return $prices;
        });


        return $prices;
    }

}
