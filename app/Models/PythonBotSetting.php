<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;

class PythonBotSetting extends Model
{
    use LogsActivity;

    protected $table = 'api_python_bot_settings';
    protected $connection = 'mysql';
    protected $fillable = ['name', 'label', 'description','type', 'value',  'status'];

    // ---- logs options ----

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
        $logOptions->logName = 'python_bot_setting';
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
            if (in_array($sort,['id','status','name','type','label','title','description','value'])){
                $query->orderBy($sort,$direction);
            }
        }
    }

    public function scopeFilter($query)
    {
        $queryString = request('query');
        if (isset($queryString) && trim($queryString) != ''){
            $query->where(function ($query) use ($queryString) {
                $query->where('name','like','%' . $queryString . '%')
                    ->orWhere('label','like','%' . $queryString . '%');
            });

        }

        $name = request('name');
        if (isset($name) && trim($name) != ''){
            $query->where('name','like','%' . $name . '%');
        }
        $label = request('label');
        if (isset($label) && trim($label) != ''){
            $query->where('label','like','%' . $label . '%');
        }

        $id = request('id');
        if (isset($id) && trim($id) != ''){
            $query->where('id',$id);
        }
    }

    /**
     * @param $key
     * @param null $default
     * @return null
     */
    public static function get($key, $default = null)
    {
        $cacheKey = 'python_bot_setting';

        $data = Cache::rememberForever($cacheKey, function () {
            $data = DB::table('api_python_bot_settings')
                ->select('id', 'name', 'value')
                ->get();

            $temp = [];
            foreach ($data as $i => $setting) {
                $temp[$setting->name] = $setting;
            }

            return $temp;
        });


        if (!isset($data[$key]) || empty($data[$key]->value)) {
            return $default;
        }


        return $data[$key]->value;
    }
}
