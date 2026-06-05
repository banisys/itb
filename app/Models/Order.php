<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Str;

class Order extends Model
{

    use UserActionsObserverableTrait;

    protected $table = 'api_orders';
    protected $fillable = ['user_id', 'order_num', 'product_orderable_id',
        'product_orderable_type', 'service_orderable_id', 'service_orderable_type',
        'amount', 'description', 'status', 'order_status'];

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasOne
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * @return MorphTo
     */
    public function productOrderable(): MorphTo
    {
        return $this->morphTo('product_orderable');
    }

    /**
     * @return MorphTo
     */
    public function serviceOrderable(): MorphTo
    {
        return $this->morphTo('service_orderable');
    }

    /**
     * @return string
     */
    public static function createOrderNumber(): string
    {
        do {
            $random = strtolower(Str::random(6));
            $order = Order::where('order_num', $random)->first();
        } while (!empty($order) || $random === 'create');

        return $random;
    }

    /**
     * @param $val
     */
    public function setCreatedAtAttribute($val)
    {
        $this->attributes['created_at'] = Helper::toGregorian($val);
    }

    /**
     * @return string|null
     */
    public function getCreatedAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['created_at']);
    }

    /**
     * @param $val
     */
    public function setUpdatedAtAttribute($val)
    {
        $this->attributes['updated_at'] = Helper::toGregorian($val);
    }

    /**
     * @return string|null
     */
    public function getUpdatedAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['updated_at']);
    }

}
