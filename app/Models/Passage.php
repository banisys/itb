<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Passage extends Model
{
    protected $table = 'api_passages';
    protected $fillable = [
        'name',
        'lat',
        'lon',
        'zoom',
        'city_id'
    ];

    /**
     * @return BelongsTo
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id');
    }


    public function sellers(): HasMany
    {
        return $this->hasMany(Seller::class);
    }
}
