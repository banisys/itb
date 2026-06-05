<?php

namespace App\Models;

use App\Helpers\Helper;
use App\Lib\Traits\ModelDateEnTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Morilog\Jalali\Jalalian;

/**
 * Class ItTakhfifService
 * @package App\Models
 * November 11, 2023
 */
class ItTakhfifService extends Model
{

    use ModelDateEnTrait;

    protected $table = 'api_it_takhfif_services';
    protected $fillable = [
        'user_id', 'start_at', 'end_at', 'type', 'amount',
        'active','sales_expert_id',
        'comment','status','terminated_date','terminate_cause_id',
        'service_date','return_amount',
        'is_deduction_sales_expert'
    ];
    protected $appends = ['start_at_fa', 'end_at_fa', 'duration', 'remain'];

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
    public function salesExpert() : BelongsTo
    {
        return $this->belongsTo(User::class,'sales_expert_id');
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
    public function banners(): HasMany
    {
        return $this->hasMany(ItTakhfifBanner::class);
    }

    /**
     * @return HasMany
     */
    public function active_banners(): HasMany
    {
        return $this->hasMany(ItTakhfifBanner::class)->where('active', 1);
    }

    /**
     * @return HasMany
     */
    public function inactive_banners(): HasMany
    {
        return $this->hasMany(ItTakhfifBanner::class)->where('active', 0);
    }

    /**
     * @return string|null
     */
    public function getStartAtFaAttribute(): ?string
    {
        if (isset($this->attributes['start_at'])) {
            $this->attributes['start_at_fa'] = Jalalian::forge($this->attributes['start_at'])
                ->format('Y/m/d H:i:s');

            return $this->attributes['start_at_fa'];
        }

        return null;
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
    public function scopeNotNotified($query): mixed
    {
        return $query->where('notified', '=', 0);
    }

    /**
     * @return string|null
     */
    public function getEndAtFaAttribute(): ?string
    {
        if (isset($this->attributes['end_at'])) {
            $this->attributes['end_at_fa'] = Jalalian::forge($this->attributes['end_at'])
                ->format('Y/m/d H:i:s');

            return $this->attributes['end_at_fa'];
        }

        return null;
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
     * @return int
     */
    public function getDurationAttribute(): int
    {
        if (isset($this->attributes['start_at']) && isset($this->attributes['end_at']) &&
            $this->attributes['start_at'] && $this->attributes['end_at']) {
            $s = new Carbon($this->attributes['start_at']);
            $e = new Carbon($this->attributes['end_at']);

            return $e->diffInDays($s);
        }

        return 0;
    }

    /**
     * @return false|int|null
     */
    public function getRemainAttribute(): bool|int|null
    {
        if (isset($this->attributes['start_at']) && isset($this->attributes['end_at']) &&
            $this->attributes['start_at'] && $this->attributes['end_at']) {
            $now = Carbon::now();
            $s = new Carbon($this->attributes['start_at']);
            $e = new Carbon($this->attributes['end_at']);

            if ($now->timestamp < $s->timestamp) {
                return false;
            }

            $d = $now->diffInDays($e);
            return $now->timestamp > $e->timestamp ? -$d : $d;
        }

        return null;
    }

}
