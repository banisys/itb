<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LinkCategory extends Model
{

    use UserActionsObserverableTrait;

    protected $table = 'api_link_categories';
    protected $fillable = ['name', 'status'];

    /**
     * @return HasMany
     */
    public function links(): HasMany
    {
        return $this->hasMany(Link::class);
    }

}
