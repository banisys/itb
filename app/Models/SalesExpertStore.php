<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * Class SalesExpertStore
 * @package App\Models
 */
class SalesExpertStore extends Pivot
{

    protected $table = 'api_sales_expert_store';
    protected $fillable = ['sales_expert_id', 'store_id', 'active', 'created_by'];

    /**
     * @return string|null
     */
    public function getCreatedAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['created_at']);
    }

    /**
     * @return string|null
     */
    public function getUpdatedAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['updated_at']);
    }

    /**
     * @return BelongsTo
     */
    public function salesExpert(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sales_expert_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(User::class, 'store_id', 'id');
    }

}
