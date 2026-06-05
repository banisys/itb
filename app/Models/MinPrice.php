<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class MinPrice
 * @package App\Models
 * December 09, 2023
 */
class MinPrice extends Model
{

    protected $table = 'api_min_prices';
    protected $fillable = [
        'product_id',
        'category_id',
        'brand_id',
        'sellers_count',
        'min_price_id',
        'min_price_amount_asc',
        'min_price_amount_desc',
        'min_price_updated_at',
        'checked_at',
    ];

    public $timestamps = false;

    /**
     * @return BelongsTo
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    /**
     * @return BelongsTo
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

}
