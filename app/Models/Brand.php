<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Brand extends Model
{

    use UserActionsObserverableTrait;

    protected $table = 'api_brands';
    protected $fillable = ['name', 'page_title', 'status', 'alias'];

    /**
     * @return HasMany
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * @return BelongsToMany
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'api_brand_category', 'brand_id', 'category_id');
    }

    /**
     * @return HasManyThrough
     */
    public function prices(): HasManyThrough
    {
        return $this->hasManyThrough(Price::class, Product::class);
    }

    /**
     * @return mixed
     */
    public function getAliasAttribute(): mixed
    {
        $search = [' ', '.', '/', '&', '+', '!'];
        $replace = ['-', '-', '-', '-', '-', '-'];

        return str_replace($search, $replace, mb_strtolower($this->attributes['name']));
    }


}
