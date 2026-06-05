<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class State
 * @package App\Models
 *
 * March 04, 2024
 */
class State extends Model
{

    protected $table = 'api_states';
    protected $fillable = ['name', 'ordering', 'status', 'bounds'];
    protected $casts = ['bounds' => 'array'];

    /**
     * @return array
     */
    public static function pluckGroupCities(): array
    {
        $states_list = self::with('cities')->get();
        $states = [];
        foreach ($states_list as $i => $state) {
            $cities = [];
            foreach ($state->cities as $j => $city) {
                $cities[$city->id] = $city->name;
            }

            $states[__('State') . ' ' . $state->name] = $cities;
        }

        return $states;
    }

    /**
     * @return HasMany
     */
    public function cities(): HasMany
    {
        return $this->hasMany(City::class);
    }

    /**
     * @return Collection|State
     */
    public function sellers(): Collection|static
    {
        $result = new Collection();

        foreach ($this->cities as $i => $city) {
            $result = $result->merge($city->sellers);
        }

        // remove the duplicates
        return $result->unique();
    }

    /**
     * @return static
     */
    public function activeSellers(): static
    {
        return $this->sellers()->where('status', 'p');
    }

}
