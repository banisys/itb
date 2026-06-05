<?php

namespace App\Lib\Traits;

use App\Models\Menu;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

/**
 * Trait GetUserMenuTrait
 * @package App\Lib\Traits
 */
trait GetUserMenuTrait
{

    /**
     * @return mixed
     */
    public function getUserMenu(): mixed
    {
        $group = 'guest';
        if (Auth::check()) {
            $user = Auth::user();
            $group = $user->group;
        }

        $cacheKey = $group . '-menu';

        // check cache state
        $this->checkCacheState($cacheKey);

        return Cache::remember($cacheKey, 900, function () use ($group) {
            return Menu::select(['id', '_lft', '_rgt', 'parent_id'])
                ->with(['children' => function ($query) {
                    $query->select(['id', '_lft', '_rgt', 'parent_id', 'name', 'link', 'icon']);
                }])
                ->where('name', $group . '-menu')
                ->whereNull('parent_id')
                ->first();
        });
    }

}
