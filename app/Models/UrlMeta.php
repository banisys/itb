<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UrlMeta extends Model
{

    protected $table = 'api_url_metas';
    protected $fillable = ['url', 'page_title', 'meta_keywords', 'meta_description', 'description_top',
        'description_bottom', 'category_id', 'brand_id', 'guaranty_id', 'type'];

    /**
     * @return BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsTo
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * @return BelongsTo
     */
    public function guaranty(): BelongsTo
    {
        return $this->belongsTo(Guaranty::class);
    }


}
