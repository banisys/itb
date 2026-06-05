<?php

namespace App\Lib\Traits;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;

/**
 * Trait GetPricesTrait
 * @package App\Lib\Traits
 */
trait GetPricesTrait
{

    /**
     * @param $product_id
     * @return array|mixed
     */
    public function getPrices($product_id): mixed
    {
        $cacheKey = 'prices-' . $product_id;


        // check cache state
        $this->checkCacheState($cacheKey);

        $url = URL::current();

        $prices = Cache::remember($cacheKey, 900, function () use ($product_id, $url) {
            $product = $this->getProduct($product_id);

            /**
             *  prices_online
             *  prices_offline
             *  prices_old
             *  low_price
             *  high_price
             *  structured_price_valid_until
             */
            $now = Carbon::now();
            $now->subDays(15);
            $now = $now->format('Y-m-d H:i:s');

            $withFields = [
                'user' => function ($query) {
                    $query->select(['id', 'city_id']);
                },
                'user.agencies' => function ($query) {
                    $query->select(['document_id', 'key', 'value']);
                },
                'user.city',
                'user.seller' => function ($query) {
                    $query->select(['id', 'user_id', 'store_name', 'alias', 'website', 'tel', 'agency',
                        'national_card', 'business_license', 'address_document', 'pre_tel']);
                },
                'guaranty' => function ($query) {
                    $query->select(['id', 'name', 'alias']);
                }
            ];


            // prices
            $prices = $product
                ->prices()
                ->select(['id', 'product_id', 'user_id', 'guaranty_id', 'guaranty_duration', 'amount', 'description',
                    'url', 'bot_url', 'bot_status', 'updated_at', 'last_updated_by'])
                ->with($withFields)
                ->orderBy('updated_at', 'desc')
                ->where('status', 'p')
                ->take(150)
                ->get();

            $prices_online = new Collection();
            $prices_offline = new Collection();
            $prices_old = new Collection();
            $high_price = null;
            $structured_price_valid_until = null;

            foreach ($prices as $i => $price) {
                $price->verified = $price->user && $price->user->seller->identity == 'a';
                if ($price->updated_at->format('Y-m-d H:i:s') >= $now) {
                    if ($price->last_updated_by === 'BOT') {
                        $price->buy_link = route('site.redirect.buy', $price->id);
                        $prices_online->push($price);
                    } else {
                        $price->buy_link = $price->user ? $price->user->seller->link : '';
                        $prices_offline->push($price);
                    }
                } else {
                    $prices_old->push($price);
                }


                // high_price
                if ($high_price) {
                    if ($price->amount > $high_price->amount) {
                        $high_price = $price;
                    }
                } else {
                    $high_price = $price;
                }
            }



            $getLowPrice = function (Collection $prices) {
                $result = null;
                foreach ($prices as $price) {
                    if ($result) {
                        if ($price->amount < $result->amount) {
                            $result = $price;
                        }
                    } else {
                        $result = $price;
                    }
                }

                return $result;
            };


            // low_price
            $low_price = null;
            if ($prices_online->count()) {
                $low_price = $getLowPrice($prices_online);
            } elseif ($prices_offline->count()) {
                $low_price = $getLowPrice($prices_offline);
            } else {
                $low_price = $getLowPrice($prices_old);
            }


            // structured_price_valid_until
            $structured_price_valid_until = isset($prices_online[0]) ? $prices_online[0]->updated_at : '';
            if (!$structured_price_valid_until) {
                $structured_price_valid_until = isset($prices_offline[0]) ? $prices_offline[0]->updated_at : '';
                if (!$structured_price_valid_until) {
                    $structured_price_valid_until = isset($prices_old[0]) ? $prices_old[0]->updated_at : '';
                }
            }
            $structured_price_valid_until = new Carbon($structured_price_valid_until);
            $structured_price_valid_until->addDays(15);
            $structured_price_valid_until = $structured_price_valid_until->format('Y-m-d');


            $analytics = function ($price) use ($url) {
                $result = [
                    'id' => ($price->user && $price->user->seller) ? $price->user->seller->id : null,
                    'store_name' => ($price->user && $price->user->seller) ? $price->user->seller->store_name : null,
                    'url' => $url,
                ];

                return join('-', $result);
            };

            // Analytics
            foreach ($prices_online as $price) {
                $price->analytics = $analytics($price);
            }
            foreach ($prices_offline as $price) {
                $price->analytics = $analytics($price);
            }
            foreach ($prices_old as $price) {
                $price->analytics = $analytics($price);
            }


            return [
                'prices_online' => $prices_online,
                'prices_offline' => $prices_offline,
                'prices_old' => $prices_old,
                'low_price' => $low_price,
                'high_price' => $high_price,
                'structured_price_valid_until' => $structured_price_valid_until,
            ];
        });


        return $prices;
    }

}
