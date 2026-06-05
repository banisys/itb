<?php

namespace App\Lib\Traits;

use App\Models\State;
use Illuminate\Support\Facades\Cache;

/**
 * Trait GetStatesTrait
 * @package App\Lib\Traits
 */
trait GetStatesTrait
{

    /**
     * @return mixed
     */
    public function getStates(): mixed
    {
        $cacheKey = 'states';


        // check cache state
        $this->checkCacheState($cacheKey);


        return Cache::remember($cacheKey, 900, function () {
            return State::select(['id', 'name', 'alias', 'code'])
                ->with([
                    'cities' => function ($query) {
                        $query
                            ->select(['id', 'name', 'alias', 'state_id'])
                            ->where('status', 'p')
                            ->orderBy('name', 'asc');
                    }
                ])
                ->where('status', 'p')
                ->orderBy('name', 'asc')
                ->get();
        });
    }

}
