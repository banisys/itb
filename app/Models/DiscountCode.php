<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;

class DiscountCode extends Model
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
        $logOptions->logName = 'discount_code';
        $logOptions->setDescriptionForEvent(function (string $eventName) {
            return $eventName;
        });
        return $logOptions;
    }

    // ---- logs options ----

    protected $table = 'api_discount_codes';
    protected $connection = 'mysql';

    protected $fillable = [
        'user_id','code','amount','type',
        'start_date_time','end_date_time',
        'used','status','title'
    ];

    /**
     * @param $val
     */
    public function setStartDateTimeAttribute($val): void
    {
        $this->attributes['start_date_time'] = Helper::toGregorian($val);
    }

    /**
     * @return string|void
     */
    public function getStartDateTimeFa()
    {
        if (!isset($this->attributes['start_date_time'])) {
            return '';
        }

        $this->attributes['start_date_time_fa'] = Helper::toJalali($this->attributes['start_date_time']);
    }

    /**
     * @param $val
     */
    public function setEndDateTimeAttribute($val): void
    {
        $this->attributes['end_date_time'] = Helper::toGregorian($val);
    }

    /**
     * @return string|void
     */
    public function getEndDateTimeFa()
    {
        if (!isset($this->attributes['end_date_time'])) {
            return '';
        }
        $this->attributes['end_date_time_fa'] = Helper::toJalali($this->attributes['start_date_time']);
    }

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany
     */
    public function uses(): HasMany
    {
        return $this->hasMany(DiscountCodeLog::class,'discount_code_id');
    }
}
