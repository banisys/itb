<?php

namespace App\Models;

use App\Helpers\Helper;
use App\Lib\Traits\ScopeFromOwnDbTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class SmsLog
 * @package App\Models
 */
class SmsLog extends Model
{

    use ScopeFromOwnDbTrait;

    protected $connection = 'mysql_log';
    protected $table = 'sms_logs';
    protected $fillable = ['user_id', 'status', 'response', 'template', 'tokens', 'mobile', 'created_at',
        'updated_at', 'time'];
    protected $casts = ['response' => 'array', 'tokens' => 'array'];

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * @return string|null
     */
    public function getCreatedAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['created_at']);
    }

    /**
     * @param $query
     * @return mixed
     * November 25, 2023
     */
    public function scopePanelExpired($query): mixed
    {
        return $query->where('template', 'ITBPanelExpired');
    }

    /**
     * @param $query
     * @param $time
     * @return mixed
     * November 25, 2023
     */
    public function scopeTime($query, $time): mixed
    {
        if (is_numeric($time)) {
            return $query->where('time', $time);
        }

        return $query;
    }

}
