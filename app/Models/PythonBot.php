<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Lib\Traits\ModelScopeSearchIdTrait;

/**
 * Class PythonBot
 * @package App\Models
 */
class PythonBot extends Model
{

    use LogsActivity;
    use ModelScopeSearchIdTrait;

    protected $table = 'api_python_bots';
    protected $connection = 'mysql';

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo
     */
    public function userAgent(): BelongsTo
    {
        return $this->belongsTo(PythonBotUserAgent::class, 'user_agent_id');
    }

    /**
     * @return HasMany
     */
    public function sitelinks(): HasMany
    {
        return $this->hasMany(PythonBotSiteLink::class, 'bot_id');
    }

    public function tapActivity(Activity $activity, string $eventName)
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
        $logOptions->logName = 'python_bot';
        $logOptions->setDescriptionForEvent(function (string $eventName) {
            return $eventName;
        });
        return $logOptions;
    }

    protected $fillable = [
        'user_id',
        'currency', //r:rial, t:tooman
        'period',
        'status',//a:approved, p:pending, r:rejected
        'comment',
        'user_agent_id',
        'is_ssr',
        'attempts',
        'processing',
        'robots_url',
        'deadline_days',
        'website_category_pre_path',
        'website_product_pre_path',
        'check_bot_status',//p => pending , r => rechecked , 'c' => 'checked'
        'check_bot_count',
        'start_crawl_date_time',
        'end_crawl_date_time',
        'price_decimal_separator',
        'active',
        'csr_per_second_requests',
        'ssr_per_second_requests',
        'csr_per_minute_requests',
        'ssr_per_minute_requests',
        'csr_per_hour_requests',
        'ssr_per_hour_requests',
    ];

    public function errorLogs(): HasMany
    {
        return $this->hasMany(PythonCrawlerLog::class, 'bot_id');
    }

    /**
     * @param array $selectors
     * @return void
     */
    public function updateSelectors(array $selectors = []): void
    {

        if (count($selectors) == 0) {
            $this->selectors()->delete();
        } else {
            $newIds = [];
            foreach ($selectors as $selector) {
                $upsertSelector = PythonBotSelector::updateOrCreate(['id' => $selector['id']], $selector);
                $newIds[] = $upsertSelector->id;
            }
            PythonBotSelector::where('bot_id', $this->id)->whereNotIn('id', $newIds)->delete();
        }
    }

    /**
     * @return hasMany
     */
    public function selectors(): HasMany
    {
        return $this->hasMany(PythonBotSelector::class, 'bot_id');
    }

    public static function cleanPriceValue($value): int
    {
        $fa = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', ','];
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', ''];
        return (int)trim(str_replace($fa, $en, $value));
    }

    /**
     * @return array|string|null
     */
    public function getCreatedAtAttribute(): array|string|null
    {
        return Helper::toJalali($this->attributes['created_at']);
    }

    /**
     * @param $query
     * @param $q
     * @return mixed
     */
    public function scopeSearch($query, $q): mixed
    {
        if (null !== $q && 0 !== stripos($q, 'id:')) {
            $query
                ->where('comment', 'like', '%' . $q . '%')
                ->orWhereHas('user', function ($query) use ($q) {
                    $query->search($q);
                });
        }

        return $query;
    }

    /**
     * @param $query
     * @param $user_id
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterUser($query, $user_id): mixed
    {
        // filter on user_id
        if (null !== $user_id) {
            $query->where('user_id', $user_id);
        }

        return $query;
    }

    /**
     * @param $query
     * @param $currency
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterCurrency($query, $currency): mixed
    {
        // t:tooman, r: rial
        if (in_array($currency, ['t', 'r'])) {
            $query->where('currency', $currency);
        }

        return $query;
    }

    /**
     * @param $query
     * @param $status
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterStatus($query, $status): mixed
    {
        // a:approved, p:pending, r:rejected
        if (in_array($status, ['a', 'r', 'p'])) {
            $query->where('status', $status);
        }

        return $query;
    }

    /**
     * @param $query
     * @param $active
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterActive($query, $active): mixed
    {
        // 0: no, 1: yes
        if (in_array($active, ['0', '1'])) {
            $query->where('active', $active);
        }

        return $query;
    }

    /**
     * @param $query
     * @param $is_ssr
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterIsSsr($query, $is_ssr): mixed
    {
        // 0: no, 1: yes
        if (in_array($is_ssr, ['0', '1'])) {
            $query->where('is_ssr', $is_ssr);
        }

        return $query;
    }

    /**
     * @param $query
     * @param $processing
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterProcessing($query, $processing): mixed
    {
        // 0: no, 1: yes
        if (in_array($processing, ['0', '1'])) {
            $query->where('processing', $processing);
        }

        return $query;
    }

    /**
     * @param $query
     * @param $check_bot_status
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterCheckBotStatus($query, $check_bot_status): mixed
    {
        // p: processing , r: rechecked , c: checked
        if (in_array($check_bot_status, ['p', 'c', 'r'])) {
            $query->where('check_bot_status', $check_bot_status);
        }

        return $query;
    }

}
