<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SellerService extends Model
{

    protected $table = 'api_seller_services';

    protected $fillable = [
        'title','type','status','options','ordering',
        'card_background','card_border_color','card_button_color'
    ];

    /**
     * @return HasMany
     */
    public function items(): HasMany
    {
        return $this->hasMany(SellerServiceItem::class,'seller_service_id');
    }

    /**
     * @param $value
     * @return mixed
     */
    public function getOptionsAttribute($value): mixed
    {
        return json_decode($value, true);
    }

    /**
     * @param $val
     * @return void
     */
    public function setOptionsAttribute($val): void
    {
        $this->attributes['options'] = json_encode($val);
    }
}
