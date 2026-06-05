<?php

namespace App\Lib\Traits;

use App\Helpers\Helper;
use App\Models\Price;
use App\Models\Seller;
use App\Models\Setting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Trait GetSellersProductsUpdatesTrait
 * @package App\Lib\Traits
 */
trait GetSellersProductsUpdatesTrait
{

    /**
     * @return mixed
     */
    public function getSellersProductsUpdates(): mixed
    {
        $cacheKey = 'sellers-products-updates';

        $cache_time = (int)Setting::get('cachetime.price', 60); // in seconds
        if ($cache_time < 60) {
            $cache_time = 60;
        }


        // check cache state
        $this->checkCacheState($cacheKey);


        return Cache::remember($cacheKey, $cache_time, function () {

            $sellers = Seller::select(['id', 'user_id', 'store_name', 'alias',
                DB::raw('(select max(updated_at) from wp_api_prices AS p where p.user_id = wp_api_sellers.user_id and p.status = \'p\') as updated_at')
                ])
                ->with(
                    [
                        'user' => function ($query) {
                            $query->select(['id', 'city_id']);
                        },
                        'user.city' => function ($query) {
                            $query->select(['id', 'name', 'state_id', 'alias']);
                        },
                        'user.city.state' => function ($query) {
                            $query->select(['id', 'name', 'alias']);
                        },
                    ]
                )
                ->orderBy('updated_at', 'desc')
                ->take(8)
                ->get();

            foreach ($sellers as $i => $seller) {
                $seller->prices = $seller->user->fivePrices;

                $seller->updated_diff = null;
                if (count($seller->user->fivePrices)) {

                    $seller->updated_diff = Helper::diffForHumans($seller->user->fivePrices[0]->updated_at);
                }
            }

            return $sellers;
        });
    }


    /**
     * @return mixed
     */
    public function getSellersProductsUpdates1(): mixed
    {
        $cacheKey = 'sellers-products-updates';

        $cache_time = (int)Setting::get('cachetime.price', 60); // in seconds
        if ($cache_time < 60) {
            $cache_time = 60;
        }


        // check cache state
        $this->checkCacheState($cacheKey);


        return Cache::remember($cacheKey, $cache_time, function () {
            $temps = Price::select('user_id')
                ->orderBy('updated_at', 'desc')
                ->where('status', 'p')
                ->take(8)
                ->distinct()
                ->get();

            $sellers = new Collection();
            foreach ($temps as $i => $temp) {
                $seller = Seller::select('id', 'user_id', 'store_name', 'alias')
                    ->with(
                        [
                            'user' => function ($query) {
                                $query->select('id', 'city_id');
                            },
                            'user.city' => function ($query) {
                                $query->select('id', 'name', 'state_id', 'alias');
                            },
                            'user.city.state' => function ($query) {
                                $query->select('id', 'name', 'alias');
                            },
                            'user.prices' => function ($query) {
                                $query
                                    ->select('id', 'product_id', 'user_id', 'guaranty_id', 'guaranty_duration', 'amount', 'updated_at')
                                    ->where('status', 'p')
                                    ->orderBy('updated_at', 'desc')
                                    ->take(5);
                            },
                            'user.prices.product' => function ($query) {
                                $query->select('id', 'name', 'title');
                            },
                            'user.prices.product.image' => function ($query) {
                                $query->select('id', 'fileable_id', 'fileable_type', 'path');
                            }
                        ]
                    )
                    ->where('user_id', $temp->user_id)
                    ->first();

                $seller->updated_diff = $seller->user->prices[0]->updated_at->diffForHumans();

                if ($seller) {
                    $sellers->push($seller);
                }
            }

            return $sellers;
        });
    }

}
