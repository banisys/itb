<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UnitGroup extends Model
{
    protected $table = 'api_unit_groups';
    protected $fillable = ['name'];
    protected $appends = ['units_count', 'indicator'];

    public function units(): HasMany
    {
        return $this->hasMany(Unit::class);
    }

    public function indicator(): HasMany
    {
        return $this->units()->where('indicator', 1)->first();
    }

    public function getIndicatorAttribute()
    {
        $indicator = $this->units()->where('indicator', 1)->first();
        if ($indicator) {
            return $indicator->name;
        } else {
            return 'بدون واحد شاخص';
        }
    }

    /**
     * @return int
     */
    public function getUnitsCountAttribute(): int
    {
        return $this->units()->count();
    }
}
