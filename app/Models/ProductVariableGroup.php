<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductVariableGroup extends Model
{
    protected $table = 'api_product_variable_groups';
    protected $fillable = ['name'];

    /**
     * @return BelongsToMany
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'api_product_variable', 'pvg_id', 'product_id');
    }

    public function variables(): HasMany
    {
        return $this->hasMany(ProductVariable::class,'pvg_id','id');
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
    public function getCreatedAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['created_at']);
    }
}
