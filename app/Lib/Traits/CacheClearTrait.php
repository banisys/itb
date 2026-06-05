<?php

namespace App\Lib\Traits;

use Illuminate\Support\Facades\Cache;

/**
 * Trait CacheClearTrait
 * @package App\Lib\Traits
 */
trait CacheClearTrait
{

    protected $cache_clear = 0;
    protected $cache_keys = [];

    /**
     * @param $cacheKey
     */
    protected function checkCacheState($cacheKey): void
    {
        if (!$this->cache_clear) {
            $this->cache_clear = session('cache:clear', 0);

            if ($this->cache_clear) {
                session()->forget('cache:clear');
            }
        }

        if ($this->cache_clear) {
            if (!isset($this->cache_keys[$cacheKey])) {
                Cache::forget($cacheKey);
                $this->cache_keys[$cacheKey] = 1;
            }
        }
    }

}
