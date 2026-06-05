<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Membership extends Model
{

    use UserActionsObserverableTrait;

    protected $table = 'api_memberships';
    protected $fillable = [
        'title', 'days_count', 'prices_count', 'price', 'status','type',
        'color','border_color','background'
    ];

    /**
     * @return HasMany
     */
    public function description(): HasMany
    {
        return $this->hasMany(MembershipDescription::class,'membership_id');
    }

    /**
     * @return MorphMany
     */
    public function orders(): MorphMany
    {
        return $this->morphMany(Order::class, 'product_orderable');
    }


}
