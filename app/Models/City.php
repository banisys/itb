<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

/**
 * Class City
 * @package App
 */
class City extends Model
{

    protected $table = 'api_cities';
	protected $fillable = ['name', 'state_id', 'ordering', 'status', 'lat', 'lon', 'zoom'];
    protected $appends = ['link'];

    /**
     * @return HasMany
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * @return BelongsTo
     */
	public function state(): BelongsTo
    {
		return $this->belongsTo(State::class);
	}

    /**
     * @return HasManyThrough
     */
    public function sellers(): HasManyThrough
    {
        return $this->hasManyThrough(Seller::class, User::class);
    }

    /**
     * @return HasManyThrough
     */
    public function activeSellers(): HasManyThrough
    {
        return $this->sellers()->where('status', 'p');
    }

    /**
     * @return string
     */
    public function getLinkAttribute(): string
    {
        // if (!isset($this->attributes['alias']) || !$this->state || !$this->state->alias) {
        //     return '';
        // }

        // return route('site.city.sellers',
        //     ['state_alias' => $this->state->alias, 'city_alias' => $this->attributes['alias']]);

        return '';
    }

    /**
     * @return HasMany
     */
    public function districts(): HasMany
    {
        return $this->hasMany(District::class);
    }

    /**
     * @param $query
     * @param $state_id
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterState($query, $state_id): mixed
    {
        if (null !== $state_id) {
            $query->where('state_id', $state_id);
        }

        return $query;
    }

}
