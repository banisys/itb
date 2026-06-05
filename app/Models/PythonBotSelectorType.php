<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class PythonBotSelectorType extends Model
{
    use LogsActivity;

    protected $table = 'api_python_bot_selector_types';
    protected $connection = 'mysql';
    protected $fillable = ['title','fa_title','status','check_currency','is_int'];

    // ---- logs options ----
    protected static array $recordEvents = ['updated','deleted'];
    public function getActivitylogOptions(): LogOptions
    {
        $logOptions = LogOptions::defaults();
        $logOptions->logName = 'python_bot_selector_type';
        $logOptions->logAttributes = [
            'title','fa_title','status','check_currency','is_int'
        ];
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
            if (in_array($sort,['id','title','fa_title','status','check_currency','is_int'])){
                $query->orderBy($sort,$direction);
            }
        }
    }
    public function scopeFilter($query)
    {
        $id = request('id');
        if (isset($id) && trim($id) != ''){
            $query->whereId($id);
        }

        $title = request('title');
        if (isset($title) && trim($title) != ''){
            $query->where('title','like','%'.$title.'%');
        }

        $fa_title = request('fa_title');
        if (isset($fa_title) && trim($fa_title) != ''){
            $query->where('fa_title','like','%'.$fa_title.'%');
        }

        $queryString = request('query');
        if (isset($queryString) && trim($queryString) != ''){
            $query->where(function ($query) use ($queryString) {
                $query->where('title','like','%'.$queryString.'%')
                    ->orWhere('fa_title','like','%'.$queryString.'%');
            });
        }

        $status = request('status');
        if (isset($status) && trim($status) != ''){
            $query->where('status',$status);
        }
    }

    /**
     * @param $query
     * @return mixed
     */
    public function scopeTitle($query): mixed
    {
        return $query->where('title', 'title');
    }

    /**
     * @param $query
     * @return mixed
     */
    public function scopePrice($query): mixed
    {
        return $query->where('title', 'price');
    }

}
