<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Morilog\Jalali\Jalalian;

class UserAction extends Model
{

    protected $table = 'api_user_actions';
    protected $fillable = ['user_id', 'action', 'actionable_type', 'actionable_id','created_at','updated_at'];

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return MorphTo
     */
    public function actionable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return mixed
     */
    public function getCreatedAtAttribute(): mixed
    {
        return Helper::toJalali($this->attributes['created_at']);
    }

    /**
     * @return string|null
     */
    public function getDayOfWeek(): ?string
    {
        if (isset($this->attributes['created_at'])) {
            $this->attributes['day_of_week'] = Jalalian::forge($this->attributes['created_at'])->format('%A');
            return  $this->attributes['day_of_week'];
        }

        return null;
    }


}
