<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * Class PythonBotUserAgent
 * @package App\Models
 */
class PythonBotUserAgent extends Model
{

    use LogsActivity;

    protected $table = 'api_python_bot_user_agents';
    protected $connection = 'mysql';
    protected $fillable = ['title','value','status'];

    // ---- logs options ----
    protected static array $recordEvents = ['created','updated','deleted'];

    /**
     * @return HasMany
     */
    public function pythonBots(): HasMany
    {
        return $this->hasMany(PythonBot::class, 'user_agent_id');
    }

    public function getActivitylogOptions(): LogOptions
    {
        $logOptions = LogOptions::defaults();
        $logOptions->logName = 'python_bot_user_agent';
        $logOptions->logAttributes = [
            'title','value','status'
        ];
        $logOptions->setDescriptionForEvent(function (string $eventName){
            return $eventName;
        });
        return $logOptions;
    }
    // ---- logs options ----

    public function scopeFilter($query)
    {
        $id = request('id');
        if (isset($id) && trim($id) != ''){
            $query->whereId($id);
        }
        $queryString = request('query');
        if (isset($queryString) && trim($queryString) != ''){
            $query->where(function ($query) use ($queryString) {
                $query->where('title','like','%'.$queryString.'%')
                    ->orWhere('value','like','%'.$queryString.'%');
            });
        }

        $value = request('value');
        if (isset($value) && trim($value) != ''){
            $query->where('value','like','%'.$value.'%');
        }

        $status = request('status');
        if (isset($status) && trim($status) != ''){
            $query->where('status',$status);
        }
    }

    public function scopeSort($query)
    {
        $sort = request('sort_field');
        $direction = request('sort_direction') ?? 'desc';
        if(isset($sort) && trim($sort) != ''){
            if (in_array($sort,['id','title','value','status'])){
                $query->orderBy($sort,$direction);
            }
        }
    }

    /**
     * @return array|string|null
     */
    public function getCreatedAtAttribute(): array|string|null
    {
        return Helper::toJalali($this->attributes['created_at']);
    }
}
