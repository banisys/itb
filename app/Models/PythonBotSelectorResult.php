<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class PythonBotSelectorResult extends Model
{
    use LogsActivity;

    protected $table = 'api_python_bot_selector_results';
    protected $connection = 'mysql';
    protected $fillable = ['selector_id','python_bot_product_id','value','status'];

// ---- logs options ----
    protected static array $recordEvents = ['updated','deleted'];
    public function getActivitylogOptions(): LogOptions
    {
        $logOptions = LogOptions::defaults();
        $logOptions->logName = 'python_bot_selector_result';
        $logOptions->logAttributes = [
            'selector_id','python_bot_product_id','value','status'
        ];
        $logOptions->setDescriptionForEvent(function (string $eventName){
            return $eventName;
        });
        return $logOptions;
    }
    // ---- logs options ----
    /**
     * @return BelongsTo
     */
    public function selector(): BelongsTo
    {
        return $this->belongsTo(PythonBotSelector::class,'selector_id');
    }

    /**
     * @return BelongsTo
     */
    public function pythonBotProduct(): BelongsTo
    {
        return $this->belongsTo(PythonBotProduct::class,'python_bot_product_id');
    }

    public function scopeSort($query)
    {
        $sort = request('sort_field');
        $direction = request('sort_direction') ?? 'desc';
        if(isset($sort) && trim($sort) != ''){
            if (in_array($sort,['id','value','status'])){
                $query->orderBy($sort,$direction);
            }
        }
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
     * @param $q
     * @return mixed
     */
    public function scopeSearch($query, $q): mixed
    {
        if (null !== $q && 0 !== stripos($q, 'id:')) {
            $query->where('value', 'like', '%' . $q . '%');
        }

        return $query;
    }

}
