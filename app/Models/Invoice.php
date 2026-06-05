<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;

class Invoice extends Model
{
    use LogsActivity;
    // ---- logs options ----

    public function tapActivity(Activity $activity, string $eventName): void
    {
        $ignoreFields = ['updated_at', 'created_at'];
        $o = [];

        foreach (array_keys($this->getDirty()) as $field) {
            if (!in_array($field, $ignoreFields)) {
                $o[$field] = ['old' => $this->getOriginal($field), 'new' => $this->$field];
            }
        }
        $activity->properties = $o;
    }

    public function getActivitylogOptions(): LogOptions
    {
        $logOptions = LogOptions::defaults();
        $logOptions->logName = 'invoice';
        $logOptions->setDescriptionForEvent(function (string $eventName) {
            return $eventName;
        });
        return $logOptions;
    }

    // ---- logs options ----

    protected $table = 'api_invoices';
    protected $connection = 'mysql';

    protected $fillable = [
        'user_id','code','discount_code_id','seller_personality_id',
        'amount','discount_amount','tax_amount','final_amount',
        'status','items','factor_url','payment_url_id', 'seen'
    ];

    /**
     * @return string|null
     */
    public function getCreatedAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['created_at']);
    }

    /**
     * @param $value
     * @return mixed
     */
    public function getItemsAttribute($value): mixed
    {
        return json_decode($value, true);
    }

    /**
     * @return BelongsTo
     */
    public function sellerPersonality(): BelongsTo
    {
        return $this->belongsTo(SellerPersonality::class);
    }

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
        return $this->hasOne(SellerPayment::class);
    }

    /**
     * @return BelongsTo
     */
    public function discountCode(): BelongsTo
    {
        return $this->belongsTo(DiscountCode::class);
    }

    /**
     * @param $val
     * @return void
     */
    public function setItemsAttribute($val): void
    {
        $this->attributes['items'] = json_encode($val);
    }
}
