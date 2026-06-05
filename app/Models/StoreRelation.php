<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class StoreRelation extends Model
{

    protected $table = 'api_store_relations';
    protected $fillable = ['text', 'store_id', 'admin_id', 'dodate', 'task_id'];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($relation) {
            $relation->tags()->sync([]);
        });

        static::deleted(function ($relation) {
            $relation->task()->delete();
        });
    }

    /**
     * @param $val
     */
    public function setCreatedAtAttribute($val)
    {
        $this->attributes['created_at'] = Helper::toGregorian($val);
    }

    /**
     * @return mixed
     */
    public function getCreatedAtAttribute(): mixed
    {
        return Helper::toJalali($this->attributes['created_at']);
    }

    /**
     * @return BelongsTo
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * @return BelongsToMany
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(RelationTag::class, 'api_relation_relation_tag', 'relation_id', 'relation_tag_id');
    }

    /**
     * @return BelongsTo
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(User::class, 'store_id');
    }

    /**
     * @return BelongsTo
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

}
