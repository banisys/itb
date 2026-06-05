<?php

namespace App\Lib\Traits;

use App\Models\SpecialSuggestion;
use Illuminate\Support\Facades\Cache;

/**
 * Trait GetWonderSuggestionsTrait
 * @package App\Lib\Traits
 */
trait GetWonderSuggestionsTrait
{

    /**
     * @return mixed
     * @deprecated
     */
    public function GetWonderSuggestions(): mixed
    {
        $cacheKey = 'wonder-suggestions';


        // check cache state
        $this->checkCacheState($cacheKey);


        return Cache::remember($cacheKey, 900, function () {
            return SpecialSuggestion::where('status', 'p')
                ->whereHas('widget.module.pages')
                ->get();
        });
    }

}
