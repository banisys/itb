<?php

namespace App\Lib\Traits;

use App\Models\Ad;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Trait GetRelatedAdsTrait
 * @package App\Lib\Traits
 */
trait GetRelatedAdsTrait
{
    /**
     * @param int|null $categoryId
     * @param int|null $brandId
     * @param int|null $productId
     */
    public function getRelatedAds(int $productId = null, int $brandId = null, int $categoryId = null): mixed
    {
        // TODO: Fix this method!
        $cacheKey = 'related-ads:' . $productId . ':' . $brandId . ':' . $categoryId;

        // check cache state
        //$this->checkCacheState($cacheKey);

        $seconds = 5 * 60;

        return Cache::remember($cacheKey, $seconds, function () use ($productId, $brandId, $categoryId) {
            $ads = new Collection();
            $remaining = 10;

            // 1: free | 2: liftup | 3: special | 5: liftup + special
            $specialty = "CASE (special + liftup)
                        WHEN 2 THEN 3
                        WHEN 1 THEN IF(liftup=1, 1, 2)
                        ELSE 0
                        END AS specialty";

            $query = Ad::select('id', 'title', 'special', 'liftup', 'district_id', DB::raw($specialty))
                    ->with('image:id,fileable_id,fileable_type,path')
                    ->with('district.city:id,name')
                    ->with('district:id,city_id,name')
                    // TODO: add `clicks` column
                    // ->orderBy('clicks', 'desc')
                    ->where('status', 'p')
                    ->orderBy('specialty', 'desc');

            if($productId) {
                $ads = $query->where('product_id', $productId)->take($remaining)->get();
                if($ads->count() > 0) {
                    $relatedAdsParams['product_id'] = $productId;
                }
                $remaining -= $ads->count();
                if($remaining > 0) {
                    if($brandId) {
                        $adIds = $ads->pluck('id')->toArray();
                        $tempAds = $query->where('brand_id', $brandId)->whereNotIn('id', $adIds)->take($remaining)->get();
                        if($tempAds->count() > 0) {
                            $relatedAdsParams['brand_id'] = $brandId;
                        }
                        $ads = $ads->merge($tempAds);
                        $remaining -= $tempAds->count();
                        if($remaining > 0) {
                            $tempAds = $this->getByCategory($ads, $query, $categoryId, $remaining);
                            if($tempAds->count() > 0) {
                                $relatedAdsParams['category_id'] = $categoryId;
                            }
                            $ads = $ads->merge($tempAds);
                        }
                    } elseif($categoryId) {
                        $tempAds = $this->getByCategory($ads, $query, $categoryId, $remaining);
                        if($tempAds->count() > 0) {
                            $relatedAdsParams['category_id'] = $categoryId;
                        }
                        $ads = $ads->merge($tempAds);
                    }
                }
            } elseif($brandId) {
                $ads = $query->where('brand_id', $brandId)->take($remaining)->get();
                if($ads->count() > 0) {
                    $relatedAdsParams['brand_id'] = $brandId;
                }
                $remaining -= $ads->count();
                if($remaining > 0 && $categoryId) {
                    $tempAds = $this->getByCategory($ads, $query, $categoryId, $remaining);
                    if($tempAds->count() > 0) {
                        $relatedAdsParams['category_id'] = $categoryId;
                    }
                    $ads = $ads->merge($tempAds);
                }
            } elseif($categoryId) {
                $tempAds = $query->where('category_id', $categoryId)->take($remaining)->get();
                if($tempAds->count() > 0) {
                    $relatedAdsParams['category_id'] = $categoryId;
                }
                $ads = $ads->merge($tempAds);
            }
            $relatedAdsLink = url('/ads');
            if(isset($relatedAdsParams)) {
                $relatedAdsLink .= '?' . http_build_query($relatedAdsParams);
            }

            $relatedAdsCount = 0;
            $query = Ad::where('status', 'p');
            if(isset($relatedAdsParams['product_id'])) {
                $query->where(function($queryInner) use ($productId, $brandId, $categoryId, $relatedAdsParams) {
                    $queryInner->where('product_id', $productId);
                    if(isset($relatedAdsParams['brand_id'])) {
                        $queryInner->orWhere('brand_id', $brandId);
                    }
                    if(isset($relatedAdsParams['category_id'])) {
                        $queryInner->orWhere('category_id', $categoryId);
                    }
                });

                $relatedAdsCount = $query->count();
            } elseif(isset($relatedAdsParams['brand_id'])) {
                $query->where(function($queryInner) use ($brandId, $categoryId, $relatedAdsParams) {
                    $queryInner->where('brand_id', $brandId);
                    if(isset($relatedAdsParams['category_id'])) {
                        $queryInner->orWhere('category_id', $categoryId);
                    }
                });

                $relatedAdsCount = $query->count();
            } elseif(isset($relatedAdsParams['category_id'])) {
                $query->where('category_id', $categoryId);

                $relatedAdsCount = $query->count();
            }

            return [
                'ads' => $ads,
                'relatedAdsLink' => $relatedAdsLink,
                'relatedAdsCount' => $relatedAdsCount,
            ];
        });
    }

    /**
     * @param $ads
     * @param $query
     * @param $categoryId
     * @param $remaining
     * @return mixed
     */
    private function getByCategory($ads, $query, $categoryId, $remaining): mixed
    {
        $adIds = $ads->pluck('id')->toArray();
        return $query->where('category_id', $categoryId)->whereNotIn('id', $adIds)->take($remaining)->get();
    }
}
