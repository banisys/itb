<?php

namespace App\Lib\Traits;

use App\Models\State;
use Illuminate\Support\Facades\Cache;

/**
 * Trait GetStatesWithDistrictsTrait
 * @package App\Lib\Traits
 */
trait GetStatesWithDistrictsTrait
{
    public function getStatesWithDistricts()
    {
        $cacheKey = 'states-districts';

        // check cache state
        $this->checkCacheState($cacheKey);

        return Cache::remember($cacheKey, 900, function() {
            $states = State::select(['id', 'name'])
                ->with([
                    'cities' => function($query) {
                        $query->select(['id', 'name', 'state_id'])
                            ->where('status', 'p')
                            ->orderBy('name', 'asc')
                            ->with(['districts' => function($query) {
                                $query->select(['id', 'city_id', 'name'])
                                    ->where('status', 'p')
                                    ->orderBy('name', 'asc');
                            }]);
                    }
                ])
                ->where('status', 'p')
                ->orderBy('name', 'asc')
                ->get();

            foreach($states as $state) {
                $state->makeHidden('id');
                foreach($state->cities as $city) {
                    $city->makeHidden(['link', 'state_id']);
                    foreach($city->districts as $district) {
                        $district->makeHidden(['city_id']);
                    }
                }
            }

            return $states;
        });
    }
}
