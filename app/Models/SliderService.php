<?php

namespace App\Models;

use App\Helpers\Helper;
use App\Lib\Traits\ModelDateEnTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class SliderService
 * @package App\Models
 * November 11, 2023
 */
class SliderService extends Module
{

    use ModelDateEnTrait;

    protected $table = 'api_slider_services';
    protected $fillable =
        [
            'user_id',
            'start_at',
            'end_at',
            'amount',
            'ordering',
            'contract_type',
            'explain',
            'active',
            'ordering',
            'content'
        ];

    protected $appends = ['duration'];

    /**
     * @return array|mixed
     */
    public function getContentAttribute(): mixed
    {
        if (!$this->attributes['content']) {
            return [];
        } else {
            return json_decode($this->attributes['content'], true);
        }
    }

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return int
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
}
