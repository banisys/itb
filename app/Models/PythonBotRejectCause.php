<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class PythonBotRejectCause extends Model
{
    protected $table = 'api_python_bot_reject_causes';
    protected $connection = 'mysql';

    protected $fillable = ['title','type','status'];

    public function scopeFilter($query)
    {
        $queryString = request('query');
        if (isset($queryString) && trim($queryString) != ''){
            $query->where('title','like','%' . $queryString . '%');
        }

        $type = request('type');
        if (isset($type) && trim($type) != ''){
            $query->where('type',$type);
        }
    }

    public function scopeSort($query)
    {
        $sort = request('sort_field');
        $direction = request('sort_direction') ?? 'desc';
        if (in_array($sort,['id','type','title','status'])){
            $query->orderBy($sort,$direction);
        }
    }
}
