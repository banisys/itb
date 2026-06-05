<?php

namespace App\Models;

use App\Lib\Traits\ModelDateEnTrait;
use Carbon\Carbon;
use Exception;
use Illuminate\Database\Eloquent\Model;
use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;

/**
 * Class MembershipService
 * @package App\Models
 * November 11, 2023
 */
class MembershipService extends Model
{

    use ModelDateEnTrait;

    protected $table = 'api_membership_services';
    protected $fillable = [
        'user_id',
        'start_at',
        'end_at',
        'active',
        'prices_count',
        'type',
        'amount',
        'sales_expert_id',
        'comment',
        'status',
        'terminated_date',
        'terminate_cause_id',
        'service_date',
        'return_amount',
        'is_deduction_sales_expert',
        'notified',
    ];
    protected $appends = ['duration'];

    /**
     * @return BelongsTo
     */
    public function terminateCause(): BelongsTo
    {
        return $this->belongsTo(TerminateCause::class);
    }

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return MorphOne
     */
    public function order(): MorphOne
    {
        return $this->morphOne(Order::class, 'service_orderable');
    }

    /**
     * @return int
     * @throws Exception
     */
    public function getDurationAttribute(): int
    {
        if (!isset($this->attributes['start_at']) || !isset($this->attributes['end_at'])) {
            return 0;
        }

        if (!$this->attributes['start_at'] || !$this->attributes['end_at']) {
            return 0;
        }

        $s = new Carbon($this->attributes['start_at']);
        $e = new Carbon($this->attributes['end_at']);

        return $e->diffInDays($s);
    }

    /**
     * @param $val
     */
    public function setStartAtAttribute($val)
    {
        $this->attributes['start_at'] = Helper::toGregorian($val);
    }

    /**
     * @param $val
     */
    public function setEndAtAttribute($val)
    {
        $this->attributes['end_at'] = Helper::toGregorian($val);
    }

    /**
     * @return null|string
     */
    public function getStartAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['start_at']);
    }

    /**
     * @return null|string
     */
    public function getEndAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['end_at']);
    }

    /**
     * @param $val
     */
    public function setServiceDateAttribute($val)
    {
        $this->attributes['service_date'] = Helper::toGregorian($val);
    }

    /**
     * @param $val
     */
    public function setTerminatedDateAttribute($val)
    {
        $this->attributes['terminated_date'] = Helper::toGregorian($val);
    }

    /**
     * @return null|string
     */
    public function getServiceDateAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['service_date']);
    }

    /**
     * @return null|string
     */
    public function getTerminatedDateAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['terminated_date']);
    }


    /**
     * @return BelongsTo
     */
    public function salesExpert(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sales_expert_id');
    }

    /**
     * @param $query
     * @param $min
     * @param $max
     * @return mixed
     * November 27, 2023
     */
    public function scopeDaysRemain($query, $min, $max): mixed
    {
        $min_date = now();
        $max_date = clone $min_date;

        $min_date->addHours($min * 24);
        $min_date = $min_date->format('Y-m-d H:i:s');

        $max_date->addHours($max * 24);
        $max_date = $max_date->format('Y-m-d H:i:s');

        return $query
            ->where('end_at', '>=', $min_date)
            ->where('end_at', '<', $max_date);
    }

    /**
     * @param $query
     * @return mixed
     * November 27, 2023
     */
    public function scopeNotified($query): mixed
    {
        return $query->where('notified', '=', 1);
    }

    /**
     * @param $query
     * @return mixed
     * November 27, 2023
     */
    public function scopeNotNotified($query): mixed
    {
        return $query->where('notified', '=', 0);
    }

}

