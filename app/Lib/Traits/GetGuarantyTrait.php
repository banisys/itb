<?php

namespace App\Lib\Traits;

use App\Models\Guaranty;
use Illuminate\Support\Facades\Cache;

/**
 * Trait GetGuarantyTrait
 * @package App\Lib\Traits
 */
trait GetGuarantyTrait
{

    /**
     * @param $guaranty_alias
     * @return mixed
     */
    public function getGuaranty($guaranty_alias): mixed
    {
        $cacheKey = 'guaranty-' . $guaranty_alias;

        // check cache state
        $this->checkCacheState($cacheKey);

        return Cache::remember($cacheKey, 900, function () use ($guaranty_alias) {
            return Guaranty::select(['id', 'name', 'alias', 'company_name', 'website', 'tel', 'fax', 'address',
                'email', 'score', 'users_score_average', 'users_score_count', 'description', 'page_title', 'meta_keywords',
                'meta_description', 'status', 'score_1_count', 'score_2_count', 'score_3_count', 'score_4_count', 'score_5_count'])
                ->with([
                    'image' => function ($query) {
                        $query->select('id', 'fileable_id', 'fileable_type', 'path');
                    }
                ])
                ->where('alias', $guaranty_alias)
                ->whereIn('status', ['a', 'p'])
                ->first();
        });
    }

}
