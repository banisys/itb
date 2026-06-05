<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Banner extends Model
{

    use UserActionsObserverableTrait;

    protected $table = 'api_banners';
    protected $fillable = ['title', 'num_days', 'price', 'position', 'status'];


    /**
     * @return MorphMany
     */
    public function orders(): MorphMany
    {
        return $this->morphMany(Order::class, 'product_orderable');
    }

}
