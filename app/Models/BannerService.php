<?php

namespace App\Models;

use App\Helpers\Helper;
use App\Lib\Traits\ModelDateEnTrait;
use Carbon\Carbon;
use Exception;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

/**
 * Class BannerService
 * @package App\Models
 * November 11, 2023
 */
class BannerService extends Module
{

    use ModelDateEnTrait;

    protected $table = 'api_banner_services';
    protected $fillable = [
        'user_id', 'module_id', 'start_at', 'end_at',
        'title', 'type', 'active', 'amount','sales_expert_id',
        'comment','status','terminated_date','terminate_cause_id',
        'service_date','return_amount',
        'is_deduction_sales_expert', 'notified'
    ];
    public $timestamps = true;

    protected $appends = ['duration'];

    public static function boot()
    {
        parent::boot();

        static::deleted(function ($bannerService) {
            $bannerService->modules()->delete();
        });
    }

    /**
     * @return BelongsTo
     */
    public function terminateCause(): BelongsTo
    {
        return $this->belongsTo(TerminateCause::class);
    }

    /**
     * @return HasMany
     */
    public function modules(): HasMany
    {
        return $this->hasMany(Module::class);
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
     * @return mixed
     */
    public function getStartAtEnAttribute(): mixed
    {
        return  $this->attributes['start_at'];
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

}
