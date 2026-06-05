<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;

class PythonBotForceSeller extends Model
{
    use LogsActivity;
    protected $table = 'api_python_bot_force_sellers';
    protected $connection = 'mysql';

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
        $logOptions->logName = 'python_bot_force_seller';
        $logOptions->setDescriptionForEvent(function (string $eventName){
            return $eventName;
        });
        return $logOptions;
    }
    // ---- logs options ----

    protected $fillable = ['seller_id','priority','status'];

    public function scopeSort($query)
    {
        $sort = request('sort_field');

        $direction = request('sort_direction') ?? 'desc';
        if(isset($sort) && trim($sort) != ''){
            if (in_array($sort,['id','seller_id','priority','status'])){
                $query->orderBy($sort,$direction);
            }elseif ($sort === 'seller.store_name'){
                $query->join('api_sellers', 'api_sellers.id', '=', 'api_python_bot_force_sellers.seller_id')
                    ->orderBy('api_sellers.store_name', $direction);
            }
        }
    }
    public function scopeFilter($query)
    {
        $id = request('id');
        if (isset($id) && trim($id) != ''){
            $query->whereId($id);
        }
        $queryString = request('query');
        if (isset($queryString) && trim($queryString) != ''){
            $query->where(function ($q) use ($queryString) {
                $q->whereHas('seller',function ($q) use ($queryString){
                    $q->where('store_name','like','%' . $queryString . '%')
                        ->orWhere('website','like','%' . $queryString . '%');
                })->whereHas('seller.user',function ($q) use ($queryString){
                    $q->where('name','like','%' . $queryString . '%');
                });
            });

        }

        $sellerName = request('seller_name');
        if (isset($sellerName) && trim($sellerName) != ''){
            $query->whereHas('seller',function ($query) use ($sellerName){
                $query->where('store_name','like','%' . $sellerName . '%');
            });
        }
    }

    /**
     * @return BelongsTo
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }
}
