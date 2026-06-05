<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductBotReader extends Module
{

    protected $table = 'api_product_bot_readers';
    protected $fillable = ['user_id', 'name_selector', 'title_selector', 'cfields_name_selector', 'cfields_value_selector',
        'images_selector', 'description_selector', 'images_attr',
        'products_list_link', 'products_list_link_type', 'status', 'active'];
    protected $appends = ['total_count', 'crawled_count'];
    public $timestamps = true;

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return mixed
     */
    public function sellerProducts(): mixed
    {
        return $this->user->sellerProducts();
    }


    /**
     * @return mixed
     */
    public function getTotalCountAttribute(): mixed
    {
        return $this->user->sellerProducts->count();
    }

    public function getCrawledCountAttribute()
    {
        return $this->user->sellerProducts()->where('status', '<>', 'created')->count();
    }

}
