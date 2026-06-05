<?php

namespace App\Lib\Traits;

use App\Models\Price;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

/**
 * Trait GetSameProductsTrait
 * @package App\Lib\Traits
 */
trait GetSameProductsTrait
{

    /**
     * @param $product_id
     * @return array
     */
    public function getSameProducts($product_id): array
    {
        // 1. name - brand - category - with-price
        // 2. name - category - with-price
        // 3. brand - category - with-price
        // 4. category - with-price

        $product = Product::select(['id', 'name', 'category_id', 'brand_id'])->find($product_id);
//        $likeValue = mb_substr($product->name, 0, 10);
        $title = explode(' ',$product->name);
        $likeValue = $title[0]." ";
        $date = now();
        $date->subDays(15);
        $count = 3;

        $query = function ($count, $likeValue = null, $brand_id = null, $category_id = null, $ids = []) use ($date) {
            $query = Price::select(['id', 'product_id', 'amount', DB::raw('count(*) as cnt')])
                ->with([
                    'product' => function ($query) {
                        $query->select('id', 'name');
                    },
                    'product.image' => function ($query) {
                        $query->select('id', 'fileable_id', 'fileable_type', 'path');
                    },
                    'product.minPriceOnline' => function ($query) {
                        $query->select('product_id', 'amount');
                    },
                    'product.minPriceOffline' => function ($query) {
                        $query->select('product_id', 'amount');
                    },
                ])
                ->whereHas('product', function ($query) use ($likeValue, $brand_id, $category_id, $ids) {
                    if ($likeValue) {
                        $query->where('name', 'like', '%' . $likeValue . '%');
                    }

                    if ($brand_id) {
                        $query->where('brand_id', $brand_id);
                    }

                    if ($category_id) {
                        $query->where('category_id', $category_id);
                    }

                    $query
                        ->where('status', 'p')
                        ->whereNotIn('id', $ids);
                })
                ->where('status', 'p')
                ->where('updated_at', '>', $date->format('Y-m-d H:i:s'))
                ->orderBy('cnt', 'desc')
                ->groupBy('product_id')
                ->take($count);

            return $query;
        };

        $json = function ($prices) {
            $result = [];
            foreach ($prices as $price) {
                $result[] = [
                    'id' => $price->product_id,
                    'name' => $price->product->name,
                    'price' => $price->product->minPriceOnline ? $price->product->minPriceOnline->amount : ($price->product->minPriceOffline ? $price->product->minPriceOffline->amount : 0),
                    'image' => [
                        'url' => $price->product->image ? $price->product->image->url : '',
                    ],
                    'link' => $price->product->link,
                    'amp_link' => $price->product->amp_link,
                    'sellers_count' => $price->cnt,
                ];
            }

            return $result;
        };

        $ids = function ($items) {
            $result = [];

            foreach ($items as $item) {
                $result[] = $item['id'];
            }

            return $result;
        };

        $result = [];

        // 1. name - brand - category - with-price
        $result = array_merge($result, $json($query($count, $likeValue, $product->brand_id, $product->category_id)->get()));

        if (count($result) < $count) {
            $count = $count - count($result);

            // 2. name - category - with-price
            $result = array_merge($result, $json($query($count, $likeValue, null, $product->category_id, $ids($result))->get()));

            if (count($result) < $count) {
                $count = $count - count($result);

                // 3. brand - category - with-price
                $result = array_merge($result, $json($query($count, null, $product->brand_id, $product->category_id, $ids($result))->get()));

                if (count($result) < $count) {
                    $count = $count - count($result);

                    // 4. category - with-price
                    $result = array_merge($result, $json($query($count, null, null, $product->category_id, $ids($result))->get()));
                }
            }
        }

        return $result;
    }

}
