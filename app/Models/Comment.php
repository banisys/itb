<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Morilog\Jalali\Jalalian;

/**
 * Class Comment
 * @package App
 */
class Comment extends Model
{

    protected $table = 'api_comments';
    protected $fillable = [
        'user_id', 'parent_id', 'commentable_id', 'commentable_type', 'name',
        'email', 'website', 'ip', 'text', 'status', 'created_at', 'score', 'likes'
    ];
    protected $appends = ['created_at_fa'];

    

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    /**
     * @return HasMany
     */
    public function children(): HasMany
    {
        return $this->hasMany(Comment::class, 'parent_id');
    }

    /**
     * @return HasMany
     */
    public function news(): HasMany
    {
        return $this->hasMany(Comment::class, 'parent_id')->where('status', 'u');
    }

    /**
     * @return MorphTo
     */
    public function commentable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @param $val
     */
    public function setCreatedAtAttribute($val)
    {
        $this->attributes['created_at'] = Helper::toGregorian($val);
    }

    /**
     * @return string|null
     */
    public function getCreatedAtFaAttribute(): ?string
    {
        $this->attributes['created_at_fa'] = null;

        if (isset($this->attributes['created_at'])) {
            $this->attributes['created_at_fa'] = Jalalian::forge($this->attributes['created_at'])->format('Y-m-d H:i:s');
        }

        return $this->attributes['created_at_fa'];
    }

    /**
     * @return string|null
     */
    public function createdAtFaFormat(): ?string
    {
        $this->attributes['created_at_fa_format'] = null;

        if (isset($this->attributes['created_at'])) {
            $this->attributes['created_at_fa_format'] = Jalalian::forge($this->attributes['created_at'])->format('%d %B %Y');
        }

        return $this->attributes['created_at_fa_format'];
    }

    public function scopeFilter($query)
    {
        $name = request('name');
        if (isset($name) && trim($name) != '' && $name != 'all') {
            $query->where('name', 'like', '%' . $name . '%');
        }

        $id = request('id');
        if (isset($id) && trim($id) != '' && $id != 'all') {
            $query->where('id', $id);
        }

        $productId = request('product_id');
        if (isset($productId) && trim($productId) != '') {
            $query->where([
                'commentable_type'=> 'product',
                'commentable_id'=> $productId
            ]);
        }
    }
}
