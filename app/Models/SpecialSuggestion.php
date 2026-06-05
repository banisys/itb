<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class SpecialSuggestion extends Model
{

    use UserActionsObserverableTrait;

    protected $table = 'api_special_suggestions';
    protected $fillable = ['widget_id', 'button1', 'button2', 'button1_link', 'button2_link', 'ordering',
        'start_at', 'end_at', 'price', 'price_with_discount', 'description', 'status', 'note'];

    /**
     * @return BelongsTo
     */
    public function widget(): BelongsTo
    {
        return $this->belongsTo(Widget::class);
    }

    /**
     * @return MorphOne
     */
    public function image(): MorphOne
    {
        return $this->morphOne(File::class, 'fileable');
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
