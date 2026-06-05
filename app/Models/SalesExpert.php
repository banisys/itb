<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SalesExpert extends BaseUser
{

    /**
     * @return HasOne
     */
    public function performance(): HasOne
    {
        return $this
            ->hasOne(Performance::class, 'expert_id')
            ->orderBy('date', 'desc');
    }

    /**
     * @return HasOne
     */
    public function turnover(): HasOne
    {
        return $this
            ->hasOne(Turnover::class, 'expert_id')
            ->where('turnover', '<>', 0)
            ->orderBy('id', 'desc');
    }

    /**
     * @return BelongsToMany
     */
    public function stores(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'api_sales_expert_store', 'sales_expert_id',
            'store_id')
            ->wherePivot('active', 1);
    }

    /**
     * @return Builder|BelongsToMany
     */
    public function activeStores(): Builder|BelongsToMany
    {
        return $this->belongsToMany(User::class, 'api_sales_expert_store', 'sales_expert_id',
        'store_id')
        ->wherePivot('active', 1)->whereHas('membershipServices');
    }

}
