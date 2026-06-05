<?php

namespace App\Lib\Traits;

use App\Models\ItTakhfifBanner;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Trait GetItTakhfifBannersTrait
 * @package App\Lib\Traits
 */
trait GetItTakhfifBannersTrait
{

    private $ttl = 3600; // 1 hours (in seconds)

    /**
     * @param $page_id
     * @param null $category_id
     * @return mixed
     */
    public function getItTakhfifBanners($page_id, $category_id = null): mixed
    {
        $cacheKey = 'it-takhfif-banners:' . $page_id . ':' . $category_id;

        // check cache state
        $this->checkCacheState($cacheKey);

        $result = Cache::remember($cacheKey, 900, function () use ($page_id, $category_id) {
            $getQuery = function () {
                return ItTakhfifBanner::select(['id', 'title', 'price', 'price_with_discount', 'it_takhfif_service_id',
                    'start_at', 'end_at', 'active', 'in_stock', 'link_owner', 'link_image', 'link_title'])
                    ->with([
                        'image' => function ($query) {
                            $query->select(['id', 'fileable_id', 'fileable_type', 'path', 'type']);
                        },
                        'service' => function ($query) {
                            $query->select(['id', 'user_id']);
                        },
                        'service.user' => function ($query) {
                            $query->select(['id']);
                        },
                        'service.user.seller' => function ($query) {
                            $query->select(['id', 'user_id', 'store_name']);
                        },
                    ])
                    ->where('active', 1);
            };

            $temp_1 = $getQuery()->whereHas('pages', function ($query) use ($page_id) {
                $query->where('id', $page_id);
            })
                ->get();

            $ids = array_map(function ($t) {
                return $t['id'];
            }, $temp_1->toArray());

            $temp_2 = new Collection();
            if ($category_id) {
                $temp_2 = $getQuery()->whereHas('categories', function ($query) use ($category_id) {
                    $query->where('id', $category_id);
                })
                    ->whereNotIn('id', $ids)
                    ->get();
            }

            $temps = $temp_1->merge($temp_2);

            $result = [];
            foreach ($temps as $temp) {
                $temp->durationSeconds();
                $temp->endAtSeconds();
                $temp->analytics();

                $temp_arr = [
                    'in_stock' => $temp->in_stock,
                    'start_at_fa' => $temp->start_at_fa,
                    'end_at_fa' => $temp->end_at_fa,
                    'end_at_seconds' => $temp->end_at_seconds,
                    'remain_days' => 0,
                    'remain_hours' => 0,
                    'remain_minutes' => 0,
//                    'link_owner' => route('site.redirect.offer', ['id' => $temp->id, 'el' => 'orange']),
//                    'link_image' => route('site.redirect.offer', ['id' => $temp->id, 'el' => 'image']),
//                    'link_title' => route('site.redirect.offer', ['id' => $temp->id, 'el' => 'green']),
                    'link_owner' => $temp->link_owner,
                    'link_image' => $temp->link_image,
                    'link_title' => $temp->link_title,
                    'price' => $temp->price,
                    'price_with_discount' => $temp->price_with_discount,
                    'title' => $temp->title,
                    'alt' => $temp->title,
                    'image' => $temp->image ? $temp->image->url : null,
                    'store_name' => $temp->service->user ? $temp->service->user->seller->store_name : null,
                    'duration_seconds' => $temp->duration_seconds,
                    'discount_percent' => $temp->price > 0 ? round((($temp->price - $temp->price_with_discount) / $temp->price) * 100) : 0,
                    'time_percent' => 0,
                    'analytics' => $temp->analytics,
                    'remain_time' => '',
                ];
                $result[] = $temp_arr;
            }

            return $result;
        });

        shuffle($result);
        return $result;
    }

}
