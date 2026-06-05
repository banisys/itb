<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class StoreRelation2 extends Model
{

    protected $table = 'api_store_relations2';
    protected $fillable = ['text', 'store_id', 'admin_id'];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($relation) {
            $relation->tags()->sync([]);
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
        return $this->belongsToMany(Relation2Tag::class, 'api_relation2_relation2_tag', 'relation2_id', 'relation2_tag_id');
    }

    /**
     * @return BelongsTo
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(User::class, 'store_id');
    }

}
