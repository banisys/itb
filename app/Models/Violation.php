<?php

namespace App\Models;

use App\Helpers\Helper;
use App\Lib\Traits\ModelScopeSearchIdTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class Violation
 * @package App\Models
 * October 28, 2023
 */
class Violation extends Model
{

    use UserActionsObserverableTrait;
    use ModelScopeSearchIdTrait;

    protected $table = 'api_violations';
    protected $fillable = ['price_id', 'notify', 'num', 'amount', 'suspend_end_at', 'cause'];

    /**
     * @return BelongsTo
     */
    public function price(): BelongsTo
    {
        return $this->belongsTo(Price::class);
    }

    /**
     * @return array|string|null
     */
    public function getCreatedAtAttribute(): array|string|null
    {
        return Helper::toJalali($this->attributes['created_at']);
    }


    /**
     * @return array|string|null
     */
    public function getSuspendEndAtAttribute(): array|string|null
    {
        return Helper::toJalali($this->attributes['suspend_end_at']);
    }

    /**
     * @param $query
     * @param $q
     * @return mixed
     */
    public function scopeSearch($query, $q): mixed
    {
        if (null !== $q && 0 !== stripos($q, 'id:')) {
            $query->where('amount', $q);
        }

        return $query;
    }

}
