<?php

namespace App\Lib\Traits;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Trait GetTagsTrait
 * @package App\Lib\Traits
 */
trait GetWidgetTrait
{
    use GetWidgetSettingTrait;

    private int $cache_seconds = 3600; // 1 hours (in seconds)

    //<================ side functions

    private function preparationProductsQuery($query)
    {
        $date = now();
        $date->subDays(15)->format('Y-m-d H:i:s');
        $related_table = 'api_products';
        return $query->
        where($related_table . '.status', 'p')->
        with([
            'image' => function ($query) {
                $query->select('id', 'fileable_id', 'fileable_type', 'path');
            }
        ])->
        select([
            $related_table . '.id',
            'name',
            $related_table . '.clicks',
            DB::raw('COUNT(DISTINCT wp_price_all.id) AS sellers_count'),
            DB::raw('IF(MIN(wp_price_bot.amount) IS NULL, MIN(wp_price_all.amount), MIN(wp_price_bot.amount)) AS amount'),
        ])->
        leftJoin('api_prices AS price_bot', function ($join) use ($date, $related_table) {
            $join
                ->on('price_bot.product_id', '=', $related_table . '.id')
                ->where('price_bot.status', 'p')
                ->where('price_bot.updated_at', '>=', $date)
                ->where('price_bot.last_updated_by', 'BOT');
        })->
        leftJoin('api_prices AS price_all', function ($join) use ($date, $related_table) {
            $join
                ->on('price_all.product_id', '=', $related_table . '.id')
                ->where('price_all.status', '=', 'p')
                ->where('price_all.updated_at', '>=', $date);
        })->
        havingRaw('IF(MIN(wp_price_bot.amount) IS NULL, MIN(wp_price_all.amount), MIN(wp_price_bot.amount))')->
        groupBy(['api_products.id']);
    }

    private function preparationProductQuery($query)
    {
        $date = now()->subDays(15)->format('Y-m-d H:i:s');
        $related_table = 'api_products';
        return $query->with([
            'image' => function ($query) {
                $query->select('id', 'fileable_id', 'fileable_type', 'path');
            }
        ])->
        select([
            $related_table . '.id',
            'name',
            $related_table . '.clicks',
            DB::raw('COUNT(DISTINCT wp_price_all.id) AS sellers_count'),
            DB::raw('IF(MIN(wp_price_bot.amount) IS NULL, MIN(wp_price_all.amount), MIN(wp_price_bot.amount)) AS amount'),
        ])->
        leftJoin('api_prices AS price_bot', function ($join) use ($date, $related_table) {
            $join
                ->on('price_bot.product_id', '=', $related_table . '.id')
                ->where('price_bot.status', 'p')
                ->where('price_bot.updated_at', '>=', $date)
                ->where('price_bot.last_updated_by', 'BOT');
        })->
        leftJoin('api_prices AS price_all', function ($join) use ($date, $related_table) {
            $join
                ->on('price_all.product_id', '=', $related_table . '.id')
                ->where('price_all.status', '=', 'p')
                ->where('price_all.updated_at', '>=', $date);
        })->
        havingRaw('IF(MIN(wp_price_bot.amount) IS NULL, MIN(wp_price_all.amount), MIN(wp_price_bot.amount))')->
        groupBy(['api_products.id']);
    }

    /*private function getRelatedPopularProducts($options, $count)
    {
        $related_table = 'api_products';
        foreach ($options as $key => $option) {
            $products = Product::where('category_id', $option['id']);
            $option['products'] = $this->preparationProductQuery($products)->
            orderBy($related_table . '.clicks', 'desc')->
            take($count)->
            get();
            if (count($option['products'])) {
                $options[$key] = $option;
            } else {
                unset($options[$key]);
            }
        }

        return $options;
    }*/

    private function getRelatedPopularProducts1($options, $count)
    {
        $related_table = 'api_products';
        foreach ($options as $key => $option) {
            $products = Product::where('category_id', $option['id']);
            $option['products'] = $this->preparationProductQuery($products)->
            orderBy($related_table . '.clicks', 'desc')->
            take($count)->
            get();
            if (count($option['products'])) {
                $options[$key] = $option;
            } else {
                unset($options[$key]);
            }
        }


        return $options;
    }

    private function getRelatedPopularProducts($options, $count)
    {
        foreach ($options as $key => $option) {
            $option['products'] = Product::select(['id', 'name', 'clicks'])
                ->where('category_id', $option['id'])
                ->withCount(['pricesAll'])
                ->with([
                    'minimumPriceBot' => function ($query) {
                        $query->select(['id', 'product_id', 'amount', 'last_updated_by']);
                    },
                    'minimumPriceMan' => function ($query) {
                        $query->select(['id', 'product_id', 'amount', 'last_updated_by']);
                    },
                    'image' => function ($query) {
                        $query->select(['id', 'fileable_id', 'fileable_type', 'path', 'title', 'alt']);
                    }
                ])
                ->where('status', 'p')
                ->where(function ($query) {
                    $query
                        ->whereHas('minimumPriceBot')
                        ->orWhereHas('minimumPriceMan');
                })
                ->orderBy('clicks', 'desc')
                ->take($count)
                ->get();
            foreach ($option['products'] as $product) {
                $product->sellers_count = $product->prices_all_count;
                $min = $product->minimumPriceAll();
                $product->amount = $min ? $min->amount : 0;
            }
            if (count($option['products'])) {
                $options[$key] = $option;
            } else {
                unset($options[$key]);
            }
        }
        return $options;
    }

    //<================ main functions

    /**
     * @param $front
     * @param $type
     * @param $position
     * @return array|false
     */
    private function getPopularProducts($front, $type = null, $position = null)
    {
        return Cache::remember('site.home.popular_products.' . $front . '.' . $type, 300, function () use ($front, $type, $position) {
            $value = $this->getWidgetSetting('widget.popular.products')['value'];
            if (!$value) {
                abort(404);
            }
            //$type => pinned /unpinned
            if ($front === 'app' && $type && $position) {
                $from = (int)$position * ((int)$value[$type . '_' . 'count']) - ((int)$value[$type . '_' . 'count'] + 1);
                $to = (int)$position * (int)$value[$type . '_' . 'count'];
                $selected_categories = collect($value[$type . '_' . 'selected_categories']);
                $options = collect($selected_categories)->
                sortBy('ordering')->
                values()->
                filter(function ($item, $index) use ($from, $to) {
                    if ($index > $from && $index < $to) {
                        return true;
                    } else {
                        return false;
                    }
                })->
                values();
                //<============
                $from = ((int)$position + 1) * (int)$value[$type . '_' . 'count'] - ((int)$value[$type . '_' . 'count'] + 1);
                $to = ((int)$position + 1) * (int)$value[$type . '_' . 'count'];
                $more_count = collect($selected_categories)->
                sortBy('ordering')->
                values()->
                filter(function ($item, $index) use ($from, $to) {
                    if ($index > $from && $index < $to) {
                        return true;
                    } else {
                        return false;
                    }
                })->
                values()->
                count();
                $products = $this->getRelatedPopularProducts($options, (int)$value[$type . '_' . 'items_count']);
                return [
                    $type => $products,
                    'more_count' => $more_count
                ];
            } else {
                $pinned_options = collect($value['pinned_selected_categories'])->
                sortBy('ordering')->
                values();
                $unpinned_options = collect($value['unpinned_selected_categories'])->
                sortBy('ordering')->
                values();
                unset($value['pinned_selected_categories']);
                unset($value['unpinned_selected_categories']);
                return [
                    'pinned' => $this->getRelatedPopularProducts($pinned_options, (int)$value['pinned_items_count']),
                    'unpinned' => $this->getRelatedPopularProducts($unpinned_options, (int)$value['unpinned_items_count']),
                    'setting' => $value
                ];
            }
        });
    }

    /**
     * @param null $count
     * @return mixed
     *
     * @deprecated
     */
    private function getBestSellingProducts1($count = null)
    {
        $count = $count ? $count : 10;
        $cache_key = 'widget-product-selling-' . $count;
        $this->checkCacheState($cache_key);
        return Cache::remember($cache_key, $this->cache_seconds, function () use ($cache_key, $count) {
            $related_table = 'api_products';
            $products = Product::query();
            return $this->preparationProductQuery($products)->
            orderBy($related_table . '.clicks', 'desc')->
            take($count)->
            get();
        });
    }


    /**
     * @param null $count
     * @return mixed
     */
    private function getBestSellingProducts($count = null)
    {
        $count = $count ? $count : 10;
        $cache_key = 'widget-product-selling-' . $count;
        $this->checkCacheState($cache_key);
        return Cache::remember($cache_key, 900, function () use ($cache_key, $count) {
            return Product::select(['id', 'name', 'clicks'])
                ->withCount([
                    'pricesAll',
//                    'clicks as clicks_count' => function ($query) {
//                        $query->where('updated_at', '>=', now()->subMonth());
//                    }
                ])
                ->with([
                    'minimumPriceBot' => function ($query) {
                        $query->select(['id', 'product_id', 'amount', 'last_updated_by']);
                    },
                    'minimumPriceMan' => function ($query) {
                        $query->select(['id', 'product_id', 'amount', 'last_updated_by']);
                    },
                    'image' => function ($query) {
                        $query->select(['id', 'fileable_id', 'fileable_type', 'path', 'title', 'alt']);
                    }
                ])
                ->where('status', 'p')
                ->where(function ($query) {
                    $query
                        ->whereHas('minimumPriceBot')
                        ->orWhereHas('minimumPriceMan');
                })
                ->orderBy('clicks_per_date', 'desc')
                ->take($count)
                ->get();
        });
    }

    /**
     * @param $count
     * @return mixed
     */
    private function getNewestProducts($count)
    {
        $count = $count ? $count : 10;
        $cache_key = 'widget-product-new-' . $count;
        $this->checkCacheState($cache_key);
        return Cache::remember($cache_key, 900, function () use ($cache_key, $count) {
            $related_table = 'api_products';
            $products = Product::query();
            return $this->preparationProductsQuery($products)->
            orderBy($related_table . '.id', 'desc')->
            take($count)->
            get();
        });
    }

    private function getImageShortcutsCategoryBrand()
    {
        $cache_key = 'widget.image.shortcuts.category.brand';
        return Cache::remember($cache_key, 900, function () use ($cache_key) {
            return $this->getWidgetSetting('widget.image.shortcuts.category.brand')['value'];
        });
    }

    private function getMobileCategories()
    {
        $cache_key = 'widget.mobile.slider.menu';
        return Cache::remember($cache_key, 900, function () use ($cache_key) {
            return $this->getWidgetSetting('widget.mobile.slider.menu')['value'];
        });
    }
}
