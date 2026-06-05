<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Task extends Model
{

    protected $table = 'api_tasks';
    protected $fillable = ['dodate', 'comment', 'status', 'notify'];

    /**
     * @return HasOne
     */
    public function storeRelation(): HasOne
    {
        return $this->hasOne(StoreRelation::class);
    }

    /**
     * @return mixed
     */
    public function getUpdatedAtAttribute(): mixed
    {
        return Helper::toJalali($this->attributes['updated_at']);
    }

}
