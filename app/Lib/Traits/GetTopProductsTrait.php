<?php

namespace App\Lib\Traits;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Trait GetTopProductsTrait
 * @package App\Lib\Traits
 */
trait GetTopProductsTrait
{

    /**
     * @param null $category_id
     * @param null $brand_id
     * @return mixed
     */
    public function getTopProducts($category_id = null, $brand_id = null): mixed
    {
        $cacheKey = 'top-products:' . $category_id . ':' . $brand_id;

        // check cache state
        $this->checkCacheState($cacheKey);


        return Cache::remember($cacheKey, 900, function () use ($category_id, $brand_id) {
            // get category
            $category = $this->getCategory($category_id);

            $count = $remain = 20;

            // define a reusable query
            $query = function () {
                return Product::select(['id', 'name', 'category_id'])
                    ->with([
                        'image' => function ($query) {
                            $query->select('id', 'fileable_id', 'fileable_type', 'path');
                        },
                        'minPrice' => function ($query) {
                            $query->select(['id', 'product_id', 'sellers_count', 'min_price_id',
                                'min_price_amount_asc']);
                        }
                    ])
                    ->orderBy('clicks', 'desc')
                    ->where('status', 'p');
                    //->where('visible', 1);
            };

            if (!$category) {
                // if category not set then get from all products

                return $query()
                    ->take($remain)
                    ->get();
            } else {
                // if category is set

                $products = new Collection();

                // get brand
                $brand = null;
                if (method_exists($this, 'getBrand')) {
                    $brand = $this->getBrand($brand_id);


                    if ($brand) {
                        // if brand is set

                        // get products from this category and brand
                        $temp = $query()
                            ->where('category_id', $category->id)
                            ->where('brand_id', $brand->id)
                            ->take($remain)
                            ->get();

                        $products = $products->merge($temp);
                        $remain = $count - $products->count();

                        if (!$remain) {
                            return $products;
                        }

                        // get products from children categories and brand
                        $temp = $query()
                            ->whereHas('category', function ($query) use ($category) {
                                $query
                                    ->where('parent_id', $category->id);
                            })
                            ->whereNotIn('id', $products->pluck('id')->toArray())
                            ->where('brand_id', $brand->id)
                            ->take($remain)
                            ->get();

                        $products = $products->merge($temp);
                        $remain = $count - $products->count();

                        if (!$remain) {
                            return $products;
                        }

                        // get products from sister categories and brand
                        $temp = $query()
                            ->whereHas('category', function ($query) use ($category) {
                                if ($category->parent) {
                                    $query
                                        ->where('parent_id', $category->parent->id);
                                }
                            })
                            ->whereNotIn('id', $products->pluck('id')->toArray())
                            ->where('brand_id', $brand->id)
                            ->take($remain)
                            ->get();

                        $products = $products->merge($temp);
                        $remain = $count - $products->count();
                        if (!$remain) {
                            return $products;
                        }
                    }
                }

                // get products from this category
                $temp = $query()
                    ->where('category_id', $category->id)
                    ->whereNotIn('id', $products->pluck('id')->toArray())
                    ->take($remain)
                    ->get();

                $products = $products->merge($temp);
                $remain = $count - $products->count();

                if (!$remain) {
                    return $products;
                }

                // get products from children categories
                $temp = $query()
                    ->whereHas('category', function ($query) use ($category) {
                        $query
                            ->where('parent_id', $category->id);
                    })
                    ->whereNotIn('id', $products->pluck('id')->toArray())
                    ->take($remain)
                    ->get();


                $products = $products->merge($temp);
                $remain = $count - $products->count();

                if (!$remain) {
                    return $products;
                }


                // get products from sister categories
                $temp = $query()
                    ->whereHas('category', function ($query) use ($category) {
                        if ($category->parent) {
                            $query
                                ->where('parent_id', $category->parent->id);
                        }
                    })
                    ->whereNotIn('id', $products->pluck('id')->toArray())
                    ->take($remain)
                    ->get();

                $products = $products->merge($temp);
                $remain = $count - $products->count();

                if (!$remain) {
                    return $products;
                }
            }

            return $products;
        });
    }


    /**
     * @param null $category_id
     * @param null $brand_id
     * @return mixed
     */
    public function getTopProducts1($category_id = null, $brand_id = null): mixed
    {
        $cacheKey = 'top-products:' . $category_id . ':' . $brand_id;


        // check cache state
        $this->checkCacheState($cacheKey);


        return Cache::remember($cacheKey, 900, function () use ($category_id, $brand_id) {
            $category = null;
            $brand = null;
            if ($category_id) {
                $category = $this->getCategory($category_id);
            }

            if ($brand_id) {
                $brand = $this->getBrand($brand_id);
            }


            /**
             *  products must:
             *  at least 1 price
             *  brand
             *  category
             *  parent_category
             *  order by prices count
             *
             *
             */
            $count = 20;
            $remain = $count;


            $query = function () use ($category, $brand) {
                return Product::select(['id', 'name', 'title'])
                    ->with([
                        'image' => function ($query) {
                            $query->select(['id', 'fileable_id', 'fileable_type', 'path']);
                        }
                    ])
                    ->where('status', 'p')
                    ->orderBy('clicks', 'desc')
                    ->orderBy('id', 'desc');
            };


            $products = new Collection();


            // category and brand
            if ($category) {
                $temp = $query()
                    ->where(function ($query) use ($category) {
                        if ($category) {
                            $query->where('category_id', $category->id);
                        }
                    })
                    ->where(function ($query) use ($brand) {
                        if ($brand) {
                            $query->where('brand_id', $brand->id);
                        }
                    })
                    ->take($remain)
                    ->get();

                $products = $products->merge($temp);

                $product_ids = array_map(function ($p) {
                    return $p['id'];
                }, $products->toArray());

                $remain = $remain - $products->count();
            }


            // parent category
            if ($remain) {

                $temp = $query()
                    ->where(function ($query) use ($category) {
                        if ($category) {
                            $query->whereHas('category', function ($query) use ($category) {
                                $query->where('parent_id', $category->id);
                            });
                        }
                    })
                    ->where(function ($query) use ($brand) {
                        if ($brand) {
                            $query->where('brand_id', $brand->id);
                        }
                    })
                    ->whereNotIn('id', $product_ids)
                    ->take($remain)
                    ->get();


                $products = $products->merge($temp);

                $product_ids = array_merge(array_map(function ($p) {
                    return $p['id'];
                }, $temp->toArray()), $product_ids);

                $remain = $remain - $products->count();
            }

            // parent category and brand
            if ($remain) {

                if ($category && $category->parent) {
                    $temp = $query()
                        ->where(function ($query) use ($category) {
                            if ($category->parent) {
                                $cat_ids = [$category->parent->id];
                                foreach ($category->parent->descendants as $i => $cat) {
                                    if ($cat->status == 'p')
                                        $cat_ids[] = $cat->id;
                                    else
                                        break;
                                }

                                //dd($cat_ids);
                                $query->whereIn('category_id', $cat_ids);
                            }
                        })
                        ->where(function ($query) use ($brand) {
                            if ($brand) {
                                $query->where('brand_id', $brand->id);
                            }
                        })
                        ->take($remain)
                        ->get();

                    $products = $products->merge($temp);
                    $remain = $remain - $products->count();
                }
            }


            // parent category
            if ($remain) {
                if ($category && $category->parent) {
                    $temp = $query()
                        ->where(function ($query) use ($category) {
                            if ($category->parent) {
                                $cat_ids = [$category->parent->id];
                                foreach ($category->parent->descendants as $i => $cat) {
                                    if ($cat->status == 'p')
                                        $cat_ids[] = $cat->id;
                                    else
                                        break;
                                }

                                $query->whereIn('category_id', $cat_ids);
                            }
                        })
                        ->take($remain)
                        ->get();

                    $products = $products->merge($temp);
                    $remain = $remain - $products->count();
                }
            }


            // all with brand
            if ($remain) {
                $temp = $query()
                    ->where(function ($query) use ($brand) {
                        if ($brand) {
                            $query->where('brand_id', $brand->id);
                        }
                    })
                    ->take($remain)
                    ->get();

                $products = $products->merge($temp);
                $remain = $remain - $products->count();
            }


            // all without brand
            if ($remain) {
                $temp = $query()
                    ->take($remain)
                    ->get();

                $products = $products->merge($temp);
            }


            return $products;
        });
    }

}
