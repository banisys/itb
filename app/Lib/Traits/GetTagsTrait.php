<?php

namespace App\Lib\Traits;

use App\Models\Tag;
use Illuminate\Support\Facades\Cache;

/**
 * Trait GetTagsTrait
 * @package App\Lib\Traits
 */
trait GetTagsTrait
{

    /**
     * @return mixed
     */
    public function getTags(): mixed
    {
        $cacheKey = 'tags';

        if ($this->cache_clear) {
            Cache::forget($cacheKey);
        }

        return Cache::remember($cacheKey, 900, function () {
            return Tag::select(['id', 'name'])
                ->where('status', 'p')
                ->orderBy('name', 'asc')
                ->get();
        });
    }

}
