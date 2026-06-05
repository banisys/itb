<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * Class PythonBotSelector
 * @package App\Models
 */
class PythonBotSelector extends Model
{

    use LogsActivity;
    protected $table = 'api_python_bot_selectors';
    protected $connection = 'mysql';
    protected $fillable = [
        'selector_type_id','bot_id',
        'xpath','status','selector',
        'attr','json_data_key',
        'check'
    ];

    /**
     * @return BelongsTo
     */
    public function pythonBot(): BelongsTo
    {
        return $this->belongsTo(PythonBot::class,'bot_id');
    }

    /**
     * @return BelongsTo
     */
    public function selectorType(): BelongsTo
    {
        return $this->belongsTo(PythonBotSelectorType::class,'selector_type_id');
    }

    public function tapActivity(Activity $activity,string $eventName)
    {
        $ignoreFields = ['updated_at', 'created_at'];
        $o = [];

        foreach (array_keys($this->getDirty()) as $field){
            if(!in_array($field,$ignoreFields)){
                $o[$field] = ['old' => $this->getOriginal($field),'new' => $this->$field];
            }
        }
        $activity->properties = $o;
    }
    public function getActivitylogOptions(): LogOptions
    {
        $logOptions = LogOptions::defaults();
        $logOptions->logName = 'python_bot_selector';
        $logOptions->setDescriptionForEvent(function (string $eventName){
            return $eventName;
        });
        return $logOptions;
    }
    // ---- logs options ----

    public function scopeSort($query)
    {
        $sort = request('sort_field');
        $direction = request('sort_direction') ?? 'desc';
        if(isset($sort) && trim($sort) != ''){
            if (in_array($sort,['id','selector','xpath','status','attr','json_data_key','check'])){
                $query->orderBy($sort,$direction);
            }
        }
    }

}
