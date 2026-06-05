<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SellerServiceItem extends Model
{
    protected $table = 'api_seller_service_items';

    protected $fillable = [
        'seller_service_id','title','status',
        'days_count','prices_count','price',
        'show_amount','type','gift','ordering',
        'card_background','card_border_color','card_button_color',
    ];

    /**
     * @return BelongsTo
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(SellerService::class,'seller_service_id');
    }
}
