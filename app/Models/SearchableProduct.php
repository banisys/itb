<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class SearchableProduct extends Model
{
    protected $table = 'api_searchable_products';
    protected $fillable = ['id','category_id', 'brand_id', 'name', 'title', 'page_title',
        'meta_keywords', 'meta_description',
    ];
    public $timestamps = false;
    /**
     * @return MorphOne
     */
    public function image(): MorphOne
    {
        return $this->morphOne(File::class, 'fileable')->orderBy('ordering','asc');
    }
    /**
     * @return BelongsToMany
     */
    public function cFields(): BelongsToMany
    {
        return $this->belongsToMany(CField::class, 'api_cfield_product', 'product_id', 'cfield_id');
    }
}
