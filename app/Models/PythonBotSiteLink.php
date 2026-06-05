<?php

namespace App\Models;

use App\Helpers\Helper;
use App\Lib\Traits\ModelScopeSearchIdTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * Class PythonBotSiteLink
 * @package App\Models
 * November 04, 2023
 */
class PythonBotSiteLink extends Model
{

    use LogsActivity;
    use ModelScopeSearchIdTrait;

    /**
     * @var string
     */
    protected $table = 'api_python_bot_site_links';
    protected $connection = 'mysql';
    /**
     * @var string[]
     */
    protected $fillable = ['link', 'status', 'bot_id', 'is_product', 'check', 'processing', 'redirect', 'attempts'];

    /**
     * @return BelongsTo
     */
    public function pythonBot(): BelongsTo
    {
        return $this->belongsTo(PythonBot::class, 'bot_id');
    }

    /**
     * @return HasOne
     */
    public function pythonProduct(): HasOne
    {
        return $this->hasOne(PythonBotProduct::class, 'site_link_id');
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
        $logOptions->logName = 'python_bot_site_link';
        $logOptions->setDescriptionForEvent(function (string $eventName) {
            return $eventName;
        });
        return $logOptions;
    }
    // ---- logs options ----


    /**
     * @return string|null
     */
    public function getCreatedAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['created_at']);
    }

    /**
     * @param $query
     * @param $q
     * @return mixed
     * October 30, 2023
     */
    public function scopeSearch($query, $q): mixed
    {
        if (null !== $q && 0 !== stripos($q, 'id:')) {
            $query->where('link', 'like', '%' . $q . '%');
        }

        return $query;
    }

    /**
     * @param $query
     * @param $is_product
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterIsProduct($query, $is_product): mixed
    {
        // 0: no, 1: yes
        if (in_array($is_product, ['0', '1'])) {
            $query->where('is_product', $is_product);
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
            $query->whereHas('pythonBot', function ($query) use ($user_id) {
                $query->filterUser($user_id);
            });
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

    /*public function scopeSort($query)
    {
        $sort = request('sort_field');
        $direction = request('sort_direction') ?? 'desc';
        if (isset($sort) && trim($sort) != '') {
            if ($sort === 'pythonBot.user.name') {
                $query->leftJoin('api_python_bots', 'api_python_bots.id', '=', 'api_python_bot_site_links.bot_id')
                    ->leftJoin('api_users', 'api_users.id', '=', 'api_python_bots.user_id')
                    ->select('api_python_bot_site_links.*')
                    ->orderBy('api_users.name', $direction);
            } elseif (in_array($sort, ['id', 'link', 'is_product', 'status', 'check'])) {
                $query->orderBy($sort, $direction);
            }
        }
    }*/

}
